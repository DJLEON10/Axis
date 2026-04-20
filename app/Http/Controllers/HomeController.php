<?php

namespace App\Http\Controllers;

use App\Models\Barrio;
use App\Models\Familiar;
use App\Models\Habitante;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if ($this->isMobileBrowser($request)) {
            return redirect()->route('gps.index');
        }

        $total = Habitante::count();
        $totalf = Familiar::count();
        $totalu = User::where('rol', 1)->count();

        $contador1 = Habitante::where('comuna_id', '1')->count();
        $contador2 = Habitante::where('comuna_id', '2')->count();
        $contador3 = Habitante::where('comuna_id', '3')->count();
        $contador4 = Habitante::where('comuna_id', '4')->count();
        $contador5 = Habitante::where('comuna_id', '5')->count();
        $contador6 = Habitante::where('comuna_id', '6')->count();

        $barrios = \App\Models\Barrio::where('estado', '1')
            ->whereNotNull('geojson_path')
            ->get(['nombre', 'geojson_path']);

        $contadoresBarrios = \App\Models\Barrio::withCount('habitantes')
            ->where('estado', '1')
            ->get()
            ->mapWithKeys(fn($b) => [$b->nombre => $b->habitantes_count]);

        $activeLocations = Location::getAllActive()->map(function ($location) {
            $location->user_name = $location->user?->name ?? 'Dispositivo';
            $location->tracker_key = (string)($location->device_token ?: 'location:' . $location->id);

            return $location;
        });

        return view('home', compact(
            'totalu',
            'total',
            'totalf',
            'contador1',
            'contador2',
            'contador3',
            'contador4',
            'contador5',
            'contador6',
            'barrios',
            'contadoresBarrios',
            'activeLocations'
        ));
    }

    protected function isMobileBrowser(Request $request): bool
    {
        return preg_match('/Android|iPhone|iPad|iPod|Mobile/i', (string) $request->userAgent()) === 1;
    }


    public function graficaHabitantes()
    {
        $habitantesPorMes = DB::table('habitantes')
            ->selectRaw('MONTH(created_at) as mes, COUNT(*) as total')
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');

        // Completa los meses vacíos con cero
        $datos = [];
        for ($i = 1; $i <= 12; $i++) {
            $datos[] = $habitantesPorMes->get($i, 0);
        }

        return view('habitantes.grafica', [
            'datos' => json_encode($datos)
        ]);
    }
}
