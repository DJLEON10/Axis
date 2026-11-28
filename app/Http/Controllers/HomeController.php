<?php

namespace App\Http\Controllers;

use App\Models\Barrio;
use App\Models\Familiar;
use App\Models\Habitante;
use App\Models\Location;
use App\Models\User;
use App\Models\EncuestaCaracterizacion;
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
        $total = Habitante::count();
        $totalf = Familiar::count();
        $totalu = User::where('rol', 1)->count();

        // Conteo dinámico y eficiente de comunas en una sola consulta
        $comunaCounts = Habitante::select('comuna_id', DB::raw('count(*) as total'))
            ->groupBy('comuna_id')
            ->pluck('total', 'comuna_id');

        $contador1 = $comunaCounts->get(1, 0);
        $contador2 = $comunaCounts->get(2, 0);
        $contador3 = $comunaCounts->get(3, 0);
        $contador4 = $comunaCounts->get(4, 0);
        $contador5 = $comunaCounts->get(5, 0);
        $contador6 = $comunaCounts->get(6, 0);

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

        // ═══════════════════════════════════════════════════════════
        // MÉTRICAS DE INTELIGENCIA ARTIFICIAL Y OBSERVATORIO SOCIAL
        // ═══════════════════════════════════════════════════════════
        $totalEncuestas = EncuestaCaracterizacion::count();
        $habitantesConEncuesta = Habitante::has('encuestas')->count();
        $coberturaEncuestas = $total > 0 ? round(($habitantesConEncuesta / $total) * 100) : 0;
        $totalEgresados = Habitante::where('proceso_aprobado', true)->count();
        $tasaExito = $total > 0 ? round(($totalEgresados / $total) * 100, 1) : 0;

        // Distribución poblacional por 1.ª Ruta Prioritaria asignada/sugerida
        $rutasDistribucion = [
            'medica'       => EncuestaCaracterizacion::where('ruta_sugerida', 'medica')->count(),
            'psiquiatrica' => EncuestaCaracterizacion::where('ruta_sugerida', 'psiquiatrica')->count(),
            'psicologica'  => EncuestaCaracterizacion::where('ruta_sugerida', 'psicologica')->count(),
            'familiar'     => EncuestaCaracterizacion::where('ruta_sugerida', 'familiar')->count(),
            'laboral'      => EncuestaCaracterizacion::where('ruta_sugerida', 'laboral')->count(),
        ];

        // Alertas epidemiológicas y críticas de salud pública
        $alertasCriticas = [
            'tbc'              => EncuestaCaracterizacion::where('sintomas_respiratorios', 1)->count(),
            'heridas'          => EncuestaCaracterizacion::where('heridas_graves', 1)->count(),
            'psicosis'         => EncuestaCaracterizacion::where('alucinaciones_delirios', 1)->count(),
            'suicida_agresivo' => EncuestaCaracterizacion::where('riesgo_suicida_agresividad', '>=', 2)->count(),
            'abstinencia'      => EncuestaCaracterizacion::where('abstinencia_severa', 1)->count(),
        ];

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
            'activeLocations',
            'totalEncuestas',
            'habitantesConEncuesta',
            'coberturaEncuestas',
            'totalEgresados',
            'tasaExito',
            'rutasDistribucion',
            'alertasCriticas'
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
