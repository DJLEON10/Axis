<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Departamento;
use App\Models\Pais;
use App\Models\Comuna;
use App\Models\TipoDocumento;
use App\Models\Barrio;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\InstitucionRequest;
use App\Models\Habitante;
use Illuminate\Database\QueryException;
use Exception;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HabitantesController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);
        // ✅ CORRECTO — cada relación directa del habitante
        $habitantes = Habitante::with(['ciudad', 'tipodocumento', 'comuna', 'barrio'])
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('nombre', 'like', "%{$search}%")
                        ->orWhere('apellido', 'like', "%{$search}%")
                        ->orWhereHas(
                            'ciudad',
                            fn($q) =>
                            $q->where('nombre', 'like', "%{$search}%")
                        )
                        ->orWhereHas(
                            'tipodocumento',
                            fn($q) =>
                            $q->where('nombre', 'like', "%{$search}%")
                        );
                }
            })->paginate($perPage);

        $barrios = \App\Models\Barrio::where('estado', '1')
            ->whereNotNull('geojson_path')
            ->get(['nombre', 'geojson_path']);
        $contadoresBarrios = \App\Models\Barrio::withCount('habitantes')
            ->where('estado', '1')
            ->get()
            ->mapWithKeys(fn($b) => [$b->nombre => $b->habitantes_count]);

        return view('habitantes.index', compact(
            'habitantes',
            'barrios',
            'contadoresBarrios'
        ));
    }

    public function create()
    {
        $paises = Pais::where('estado', '=', '1')->orderBy('nombre')->get();
        $departamentos = Departamento::where('estado', '=', '1')->orderBy('nombre')->get();
        $ciudads = Ciudad::where('estado', '=', '1')->orderBy('nombre')->get();
        $tipodocumentos = TipoDocumento::where('estado', '=', '1')->orderBy('nombre')->get();
        $comunas = Comuna::where('estado', '=', '1')->orderBy('nombre')->get();
        $barrios = Barrio::where('estado', '=', '1')->orderBy('nombre')->get();
        $locations = Location::with('user:id,name,email')
            ->latest('updated_at')
            ->limit(15)
            ->get();

        $locations = $locations->map(function ($location) {
            $location->is_recent = optional($location->updated_at)->greaterThan(now()->subMinutes(2));
            $location->display_label = sprintf(
                '#%s | %s | %s | %s',
                $location->id,
                $location->user?->name ?? 'Dispositivo',
                optional($location->updated_at)->format('d/m/Y H:i'),
                $location->is_recent ? 'Activa' : 'Última ubicación'
            );

            return $location;
        });

        return view('habitantes.create', compact('departamentos', 'tipodocumentos', 'ciudads', 'paises', 'comunas', 'barrios', 'locations'));
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->merge([
                'id_location' => $request->filled('id_location') ? $request->id_location : null,
            ]);

            $request->validate([
                'id_location' => 'nullable|exists:locations,id',
            ]);

            $image = $request->file('image');
            $slug = Str::slug($request->nombre);
            if (isset($image)) {
                $currentDate = Carbon::now()->toDateString();
                $imagename = $slug . '-' . $currentDate . '-' . uniqid() . '.' . $image->getClientOriginalExtension();

                if (!file_exists('uploads/habitante')) {
                    mkdir('uploads/habitante', 0777, true);
                }
                $image->move('uploads/habitante', $imagename);
            } else {
                $imagename = "";
            }

            $habitante = new Habitante();
            $habitante->tipodocumento_id = $request->tipodocumento_id;
            $habitante->ciudad_id = $request->ciudad_id;
            $habitante->nombre = $request->nombre;
            $habitante->apellido = $request->apellido;
            $habitante->descripcion = $request->descripcion;
            $habitante->comuna_id = $request->comuna_id;
            $habitante->barrio_id = $request->barrio_id;
            $habitante->id_location = $request->id_location;
            $habitante->numerodocumento = $request->numerodocumento;
            $habitante->image = $imagename;
            $habitante->estado = 1;
            $habitante->registradopor = $request->user()->id;
            $habitante->save();

            $idhabitante = $habitante->id;



            DB::commit();
            return redirect()->route('habitantes.show', $habitante->id)
                ->with('successMsg', 'Habitante registrado exitosamente. Ahora puedes aplicar la Encuesta de Caracterización para calcular su Ruta de Inserción con IA.');
        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('errorMsg', 'Error al registrar la información');
        }
    }

    public function show(Habitante $habitante)
    {
        $habitante->loadMissing([
            'ciudad.departamento.pais',
            'tipodocumento',
            'comuna',
            'barrio',
            'location.user',
            'latestEncuesta.profesionalDecisor',
            'latestEncuesta.encuestador',
            'encuestas',
            'evoluciones.profesional',
            'familiares',
        ]);

        $departamento = $habitante->ciudad?->departamento;
        $pais = $departamento?->pais;
        $tipoDocumento = $habitante->tipodocumento;
        $comuna = $habitante->comuna;
        $barrio = $habitante->barrio;
        $latestEncuesta = $habitante->latestEncuesta;
        $encuestas = $habitante->encuestas;
        $evoluciones = $habitante->evoluciones;
        $linkedLocation = $habitante->location ? [
            'id' => $habitante->location->id,
            'user_id' => $habitante->location->user_id,
            'user_name' => $habitante->location->user?->name,
            'user_email' => $habitante->location->user?->email,
            'latitude' => (float) $habitante->location->latitude,
            'longitude' => (float) $habitante->location->longitude,
            'accuracy' => (float) ($habitante->location->accuracy ?? 0),
            'speed' => (float) ($habitante->location->speed ?? 0),
            'heading' => (float) ($habitante->location->heading ?? 0),
            'device_name' => $habitante->location->device_name,
            'is_active' => (bool) $habitante->location->is_active,
            'updated_at' => optional($habitante->location->updated_at)->toIso8601String(),
            'updated_at_human' => optional($habitante->location->updated_at)->format('d/m/Y H:i:s'),
        ] : null;

        // 👇 Solo el barrio del habitante
        $geojsonBarrio = null;
        if ($barrio && $barrio->geojson_path) {
            $path = public_path($barrio->geojson_path);
            if (file_exists($path)) {
                $geojsonBarrio = json_decode(file_get_contents($path), true);
            }
        }

        return view('habitantes.show', compact(
            'habitante', 'departamento', 'pais',
            'tipoDocumento', 'barrio', 'comuna',
            'geojsonBarrio', 'linkedLocation',
            'latestEncuesta', 'encuestas', 'evoluciones'
        ));
    }

    /**
     * Genera la vista formal lista para impresión / PDF de la Ficha Integral del Habitante.
     */
    public function imprimirFicha(Habitante $habitante)
    {
        $habitante->loadMissing([
            'ciudad.departamento.pais',
            'tipodocumento',
            'comuna',
            'barrio',
            'familiares',
            'location',
            'latestEncuesta.profesionalDecisor',
            'latestEncuesta.encuestador',
            'evoluciones.profesional',
            'aprobador',
        ]);

        $latestEncuesta = $habitante->latestEncuesta;
        $evoluciones = $habitante->evoluciones;

        return view('habitantes.imprimir', compact('habitante', 'latestEncuesta', 'evoluciones'));
    }

    public function edit(Habitante $habitante)
    {
        $departamentos = Departamento::all();
        $tipodocumentos = TipoDocumento::all();
        $paises = Pais::all();
        $ciudads = Ciudad::all();
        $comunas = Comuna::all();
        $barrios = Barrio::all();
        $locations = Location::with('user:id,name,email')
            ->latest('updated_at')
            ->limit(15)
            ->get()
            ->map(function ($location) {
                $location->is_recent = optional($location->updated_at)->greaterThan(now()->subMinutes(2));
                $location->display_label = sprintf(
                    '#%s | %s | %s | %s',
                    $location->id,
                    $location->user?->name ?? 'Dispositivo',
                    optional($location->updated_at)->format('d/m/Y H:i'),
                    $location->is_recent ? 'Activa' : 'Última ubicación'
                );

                return $location;
            });

        return view('habitantes.edit', compact('tipodocumentos', 'departamentos', 'ciudads', 'habitante', 'paises', 'comunas', 'barrios', 'locations'));
    }

    public function update(Request $request, Habitante $habitante)
    {
        $request->merge([
            'id_location' => $request->filled('id_location') ? $request->id_location : null,
        ]);

        $request->validate([
            'id_location' => 'nullable|exists:locations,id',
        ]);

        // Verificar si se ha subido una nueva imagen
        if ($request->hasFile('image')) {
            // Obtener la nueva imagen
            $image = $request->file('image');
            $slug = Str::slug($request->nombre); // Usar Str::slug() en lugar de str_slug()
            $currentDate = Carbon::now()->toDateString();
            $imageName = $slug . '-' . $currentDate . '.' . $image->getClientOriginalExtension();

            // Verificar si ya existe una imagen y eliminarla
            if (Storage::disk('public')->exists('uploads/habitantes/' . $habitante->image)) {
                Storage::disk('public')->delete('uploads/habitantes/' . $habitante->image);
            }

            // Guardar la nueva imagen
            $image->storeAs('uploads/habitantes/', $imageName, 'public');
        } else {
            // Mantener la imagen actual si no se sube una nueva
            $imageName = $habitante->image;
        }

        // Actualizar la institución con los datos recibidos
        $habitante->update($request->all());
        $habitante->image = $imageName;
        $habitante->save();

        return redirect()->route('habitantes.index')->with('successMsg', 'El registro se actualizó exitosamente');
    }

    public function destroy(Habitante $habitante)
    {
        try {
            $habitante->delete();
            return redirect()->route('habitantes.index')->with('successMsg', 'El registro se eliminó exitosamente');
        } catch (QueryException $e) {
            // Capturar y manejar violaciones de restricción de clave foránea
            Log::error('Error al eliminar el ciudad: ' . $e->getMessage());
            return redirect()->route('habitantes.index')->withErrors('El registro que desea eliminar tiene información relacionada. Comuníquese con el Administrador');
        } catch (Exception $e) {
            // Capturar y manejar cualquier otra excepción
            Log::error('Error inesperado al eliminar el ciudad: ' . $e->getMessage());
            return redirect()->route('habitantes.index')->withErrors('Ocurrió un error inesperado al eliminar el registro. Comuníquese con el Administrador');
        }
    }

    public function cambioestadohabitante(Request $request)
    {
        $habitante = Habitante::find($request->id);
        $habitante->estado = $request->estado;
        $habitante->save();
    }

    public function getDepartamentos(Request $request)
    {
        $detalleDepartamentos = Departamento::select('departamentos.id', 'departamentos.nombre')
            ->where('departamentos.pais_id', $request->pais_id)
            ->orderBy('departamentos.nombre')
            ->get();

        if (count($detalleDepartamentos) > 0) {
            return response()->json($detalleDepartamentos);
        } else {
            return response()->json(['message' => 'No se encontraron departamentos'], 404);
        }
    }

    public function getCiudads(Request $request)
    {
        $detalleCiudades = Ciudad::select('ciudads.id', 'ciudads.nombre')
            ->where('ciudads.departamento_id', $request->departamento_id)
            ->orderBy('ciudads.nombre')
            ->get();

        if (count($detalleCiudades) > 0) {
            return response()->json($detalleCiudades);
        } else {
            return response()->json(['message' => 'No se encontraron ciudades'], 404);
        }
    }

    public function getDepartamentosEdit(Request $request)
    {
        if ($request->ajax()) {
            if ($request->ajax()) {
                $detalleDepartamentos = Departamento::select('departamentos.id', 'departamentos.nombre')
                    ->join('paises', 'paises.id', '=', 'departamentos.pais_id')
                    ->where('departamentos.pais_id', $request->pais_id)
                    ->orderBy('departamentos.nombre')
                    ->get();
                foreach ($detalleDepartamentos as $detalleDepartamento) {
                    $departamentosArray[$detalleDepartamento->id] = $detalleDepartamento->nombre;
                }
                return response()->json($departamentosArray);
            }
        }
    }

    public function getCiudadsEdit(Request $request)
    {
        if ($request->ajax()) {
            if ($request->ajax()) {
                $detalleCiudades = Ciudad::select('ciudads.id', 'ciudads.nombre')
                    ->join('departamentos', 'departamentos.id', '=', 'ciudads.departamento_id')
                    ->where('ciudads.departamento_id', $request->departamento_id)
                    ->orderBy('ciudads.nombre')
                    ->get();
                foreach ($detalleCiudades as $detalleCiudad) {
                    $ciudadsArray[$detalleCiudad->id] = $detalleCiudad->nombre;
                }
                return response()->json($ciudadsArray);
            }
        }
    }
    public function getBarrios(Request $request)
    {
        $detalleBarrios = Barrio::select('barrios.id', 'barrios.nombre')
            ->where('barrios.comuna_id', $request->comuna_id)
            ->where('barrios.estado', '1')
            ->orderBy('barrios.nombre')
            ->get();

        if (count($detalleBarrios) > 0) {
            return response()->json($detalleBarrios);
        } else {
            return response()->json(['message' => 'No se encontraron barrios'], 404);
        }
    }

    /**
     * Aprueba y certifica formalmente la culminación del 100% del proceso del habitante.
     */
    public function aprobarProceso(Request $request, Habitante $habitante)
    {
        $request->validate([
            'observacion_aprobacion' => 'nullable|string|max:1000',
        ]);

        $habitante->proceso_aprobado = true;
        $habitante->fecha_aprobacion = now();
        $habitante->observacion_aprobacion = $request->input('observacion_aprobacion') 
            ?? 'Proceso de intervención multidimensional, restablecimiento de derechos y ruta laboral culminado con éxito al 100%.';
        $habitante->aprobado_por = Auth::id();
        $habitante->save();

        return redirect()->route('habitantes.show', $habitante->id)
            ->with('successMsg', '¡Proceso de egreso exitoso certificado y aprobado con éxito!');
    }

    /**
     * Revierte la aprobación de culminación (en caso de reapertura de caso o seguimiento).
     */
    public function revertirAprobacion(Habitante $habitante)
    {
        $habitante->proceso_aprobado = false;
        $habitante->fecha_aprobacion = null;
        $habitante->observacion_aprobacion = null;
        $habitante->aprobado_por = null;
        $habitante->save();

        return redirect()->route('habitantes.show', $habitante->id)
            ->with('successMsg', 'La certificación de egreso ha sido revertida. Caso reactivado para seguimiento.');
    }
}
