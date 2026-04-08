<?php

namespace App\Http\Controllers;

use App\Models\Comuna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Exception;
use Illuminate\Support\Facades\Log;

class ComunaController extends Controller
{
    public function index(Request $request)
    {
        $search  = $request->input('search');
        $perPage = $request->input('per_page', 10);

        $comunas = Comuna::withCount('habitantes')
            ->where(function ($query) use ($search) {
                if ($search) {
                    $query->where('nombre', 'like', "%{$search}%")
                        ->orWhere('numero', 'like', "%{$search}%");
                }
            })
            ->orderBy('numero')
            ->paginate($perPage);

        return view('comunas.index', compact('comunas'));
    }

    public function create()
    {
        return view('comunas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'numero' => 'required|integer|unique:comunas,numero|min:1|max:7',
        ]);

        Comuna::create([
            'numero'       => $request->numero,
            'nombre'       => $request->nombre,
            'estado'       => '1',
            'registradopor' => auth()->user()->name ?? 'Sistema',
        ]);
        return redirect()->route('comunas.index')
            ->with('successMsg', 'La comuna se guardó exitosamente');
    }

    public function show(Comuna $comuna)
    {
        $comuna->load(['barrios', 'habitantes']);
        return view('comunas.show', compact('comuna'));
    }

    public function edit(Comuna $comuna)
    {
        return view('comunas.edit', compact('comuna'));
    }

    public function update(Request $request, Comuna $comuna)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'numero' => 'required|integer|unique:comunas,numero,' . $comuna->id . '|min:1|max:7',
        ]);

        $comuna->update([
            'nombre'       => $request->nombre,
            'numero'    => $request->numero,
        ]);
        return redirect()->route('comunas.index')
            ->with('successMsg', 'La comuna se actualizó exitosamente');
    }

    public function destroy(Comuna $comuna)
    {
        try {
            $comuna->delete();
            return redirect()->route('comunas.index')
                ->with('successMsg', 'La comuna se eliminó exitosamente');
        } catch (QueryException $e) {
            Log::error('Error al eliminar la comuna: ' . $e->getMessage());
            return redirect()->route('comunas.index')
                ->withErrors('La comuna tiene información relacionada. Comuníquese con el Administrador');
        } catch (Exception $e) {
            Log::error('Error inesperado al eliminar la comuna: ' . $e->getMessage());
            return redirect()->route('comunas.index')
                ->withErrors('Ocurrió un error inesperado. Comuníquese con el Administrador');
        }
    }

    public function cambioestadocomuna(Request $request)
    {
        $comuna = Comuna::find($request->id);
        $comuna->estado = $request->estado;
        $comuna->save();
    }
}
