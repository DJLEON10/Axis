<?php

namespace App\Http\Controllers;

use App\Http\Requests\FamiliarRequest;
use App\Models\Familiar;
use App\Models\Habitante;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class FamiliarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $familiares = Familiar::with(['habitante.barrio', 'habitante.comuna'])
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('nombre', 'like', "%{$search}%")
                        ->orWhere('celular', 'like', "%{$search}%")
                        ->orWhere('parentezco', 'like', "%{$search}%")
                        ->orWhereHas('habitante', function ($q) use ($search) {
                            $q->where('nombre', 'like', "%{$search}%")
                              ->orWhere('apellido', 'like', "%{$search}%")
                              ->orWhere('numerodocumento', 'like', "%{$search}%");
                        });
                }
            })
            ->latest('id')
            ->paginate($perPage);

        return view('familiares.index', compact('familiares'));
    }

    public function create()
    {
        $habitantes = Habitante::where('estado', '1')->orderBy('nombre')->get();
        return view('familiares.create', compact('habitantes'));
    }

    public function store(FamiliarRequest $request)
    {
        $data = $request->validated();
        $data['estado'] = $request->input('estado', '1');
        $data['registradopor'] = Auth::id() ?? 1;

        Familiar::create($data);

        return redirect()->route('familiares.index')->with('successMsg', 'Familiar registrado exitosamente');
    }

    public function show($id)
    {
        $familiar = Familiar::with([
            'habitante.tipodocumento',
            'habitante.barrio',
            'habitante.comuna',
            'habitante.latestEncuesta',
            'registrador'
        ])->findOrFail($id);

        return view('familiares.show', compact('familiar'));
    }

    public function edit(Familiar $familiar)
    {
        $habitantes = Habitante::orderBy('nombre')->get();
        return view('familiares.edit', compact('familiar', 'habitantes'));
    }

    public function update(FamiliarRequest $request, Familiar $familiar)
    {
        $familiar->update($request->validated());

        return redirect()->route('familiares.index')->with('successMsg', 'Familiar actualizado exitosamente');
    }

    public function destroy(Familiar $familiar)
    {
        try {
            $familiar->delete();
            return redirect()->route('familiares.index')->with('successMsg', 'El registro se eliminó exitosamente');
        } catch (QueryException $e) {
            Log::error('Error al eliminar el familiar: ' . $e->getMessage());
            return redirect()->route('familiares.index')->withErrors('El registro que desea eliminar tiene información relacionada. Comuníquese con el Administrador');
        } catch (Exception $e) {
            Log::error('Error inesperado al eliminar el familiar: ' . $e->getMessage());
            return redirect()->route('familiares.index')->withErrors('Ocurrió un error inesperado al eliminar el registro.');
        }
    }

    public function cambioestadofamiliar(Request $request)
    {
        $familiar = Familiar::find($request->id);
        if ($familiar) {
            $familiar->estado = $request->estado;
            $familiar->save();
            return response()->json([
                'success' => 'Estado actualizado exitosamente'
            ]);
        }
        return response()->json([
            'error' => 'Familiar no encontrado'
        ], 404);
    }

    public function getFamiliares(Request $request)
    {
        $habitanteId = $request->habitante_id;
        $familiares = Familiar::where('habitante_id', $habitanteId)->get(['id', 'nombre', 'parentezco', 'celular']);
        return response()->json($familiares);
    }
}
