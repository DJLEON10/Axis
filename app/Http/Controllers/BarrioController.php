<?php

namespace App\Http\Controllers;

use App\Models\Barrio;
use App\Models\Comuna;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Exception;

class BarrioController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $barrios = Barrio::with('comuna')
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('nombre', 'like', "%{$search}%")
                        ->orWhereHas(
                            'comuna',
                            fn($q) =>
                            $q->where('nombre', 'like', "%{$search}%")
                        );
                }
            })
            ->orderBy('comuna_id')
            ->orderBy('nombre')
            ->paginate($perPage);

        return view('barrios.index', compact('barrios'));
    }

    public function create()
    {
        $comunas = Comuna::orderBy('numero')->get();
        return view('barrios.create', compact('comunas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|string|max:100',
            'comuna_id' => 'required|exists:comunas,id',
        ]);

        // Genera el path automaticamente
        $geojsonPath = Barrio::generarGeoJsonPath($request->nombre);

        Barrio::create([
            'nombre'       => $request->nombre,
            'comuna_id'    => $request->comuna_id,
            'geojson_path' => file_exists(public_path($geojsonPath)) ? $geojsonPath : null,
            'estado'       => '1',
            'registradopor' => auth()->user()->name ?? 'Sistema',
        ]);

        return redirect()->route('barrios.index')
            ->with('successMsg', 'El barrio se guardó exitosamente');
    }

    public function show(Barrio $barrio)
    {
        $barrio->load(['comuna', 'habitantes']);
        return view('barrios.show', compact('barrio'));
    }

    public function edit(Barrio $barrio)
    {
        $comunas = Comuna::orderBy('numero')->get();
        return view('barrios.edit', compact('barrio', 'comunas'));
    }

    public function update(Request $request, Barrio $barrio)
    {
        $request->validate([
            'nombre'    => 'required|string|max:100',
            'comuna_id' => 'required|exists:comunas,id',
        ]);

        $geojsonPath = Barrio::generarGeoJsonPath($request->nombre);

        $barrio->update([
            'nombre'       => $request->nombre,
            'comuna_id'    => $request->comuna_id,
            'geojson_path' => file_exists(public_path($geojsonPath)) ? $geojsonPath : null,
        ]);

        return redirect()->route('barrios.index')
            ->with('successMsg', 'El barrio se actualizó exitosamente');
    }

    public function destroy(Barrio $barrio)
    {
        try {
            $barrio->delete();
            return redirect()->route('barrios.index')
                ->with('successMsg', 'El barrio se eliminó exitosamente');
        } catch (QueryException $e) {
            Log::error('Error al eliminar el barrio: ' . $e->getMessage());
            return redirect()->route('barrios.index')
                ->withErrors('El barrio tiene información relacionada. Comuníquese con el Administrador');
        } catch (Exception $e) {
            Log::error('Error inesperado al eliminar el barrio: ' . $e->getMessage());
            return redirect()->route('barrios.index')
                ->withErrors('Ocurrió un error inesperado. Comuníquese con el Administrador');
        }
    }

    public function cambioestadobarrio(Request $request)
    {
        $barrio = Barrio::find($request->id);
        $barrio->estado = $request->estado;
        $barrio->save();
    }
}
