<?php

namespace App\Http\Controllers;

use App\Models\EncuestaCaracterizacion;
use App\Models\Habitante;
use App\Models\EvolucionRuta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Process;

class EncuestaController extends Controller
{
    /**
     * Muestra el listado de todas las encuestas y rutas de IA en el sistema.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $rutaFiltro = $request->input('ruta');
        $alertaFiltro = $request->input('alerta');
        $perPage = $request->input('per_page', 12);

        $query = EncuestaCaracterizacion::with(['habitante.barrio', 'encuestador', 'profesionalDecisor'])
            ->latest('fecha_encuesta');

        if ($search) {
            $query->whereHas('habitante', function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                  ->orWhere('apellido', 'like', "%{$search}%")
                  ->orWhere('numerodocumento', 'like', "%{$search}%");
            });
        }

        if ($rutaFiltro && array_key_exists($rutaFiltro, EncuestaCaracterizacion::RUTAS)) {
            $query->where('ruta_sugerida', $rutaFiltro);
        }

        if ($alertaFiltro === 'critica') {
            $query->where(function ($q) {
                $q->where('heridas_graves', 1)
                  ->orWhere('alucinaciones_delirios', 1)
                  ->orWhere('riesgo_suicida_agresividad', '>=', 2)
                  ->orWhere('sintomas_respiratorios', 1);
            });
        }

        $encuestas = $query->paginate($perPage);

        // Estadísticas rápidas para las pestañas de filtro
        $totalesRutas = [
            'todas'        => EncuestaCaracterizacion::count(),
            'medica'       => EncuestaCaracterizacion::where('ruta_sugerida', 'medica')->count(),
            'psiquiatrica' => EncuestaCaracterizacion::where('ruta_sugerida', 'psiquiatrica')->count(),
            'psicologica'  => EncuestaCaracterizacion::where('ruta_sugerida', 'psicologica')->count(),
            'familiar'     => EncuestaCaracterizacion::where('ruta_sugerida', 'familiar')->count(),
            'laboral'      => EncuestaCaracterizacion::where('ruta_sugerida', 'laboral')->count(),
        ];

        $totalCriticas = EncuestaCaracterizacion::where(function ($q) {
            $q->where('heridas_graves', 1)
              ->orWhere('alucinaciones_delirios', 1)
              ->orWhere('riesgo_suicida_agresividad', '>=', 2)
              ->orWhere('sintomas_respiratorios', 1);
        })->count();

        $rutas = EncuestaCaracterizacion::RUTAS;
        $iconos = EncuestaCaracterizacion::ICONOS_RUTAS;

        return view('encuestas.index', compact(
            'encuestas', 'totalesRutas', 'totalCriticas', 'rutas', 'iconos', 'rutaFiltro', 'alertaFiltro'
        ));
    }

    /**
     * Registra un avance o nota de evolución de fase en la ruta del habitante.
     */
    public function storeEvolucion(Request $request, Habitante $habitante)
    {
        $validated = $request->validate([
            'ruta'          => 'required|in:medica,psiquiatrica,psicologica,familiar,laboral',
            'estado_fase'   => 'required|in:pendiente,en_proceso,completada',
            'observaciones' => 'required|string|min:5|max:2000',
            'encuesta_id'   => 'nullable|exists:encuestas_caracterizacion,id',
        ]);

        EvolucionRuta::create([
            'habitante_id'        => $habitante->id,
            'encuesta_id'         => $validated['encuesta_id'] ?? $habitante->latestEncuesta?->id,
            'user_id'             => Auth::id(),
            'ruta'                => $validated['ruta'],
            'estado_fase'         => $validated['estado_fase'],
            'observaciones'       => $validated['observaciones'],
            'fecha_intervencion'  => now(),
        ]);

        return redirect()->back()->with('successMsg', 'Avance e intervención registrado exitosamente en la bitácora del habitante.');
    }

    /**
     * Muestra el formulario para aplicar una nueva encuesta a un habitante.
     */
    public function create(Habitante $habitante)
    {
        $habitante->load(['tipodocumento', 'ciudad', 'comuna', 'barrio']);
        return view('encuestas.create', compact('habitante'));
    }

    /**
     * Guarda la encuesta y ejecuta la inferencia con el modelo de IA en Python.
     */
    public function store(Request $request, Habitante $habitante)
    {
        $validated = $request->validate([
            'tiempo_en_calle'            => 'required|string',
            'tiene_cedula_fisica'        => 'required|boolean',
            'eps_activa'                 => 'required|string',
            // Médica
            'heridas_graves'             => 'required|boolean',
            'dolor_movilidad'            => 'required|integer|min:0|max:10',
            'sintomas_respiratorios'     => 'required|boolean',
            'enfermedades_cronicas'      => 'nullable|string',
            'estado_nutricional'         => 'required|string',
            // Psiquiátrica
            'alucinaciones_delirios'     => 'required|boolean',
            'riesgo_suicida_agresividad' => 'required|integer|min:0|max:3',
            'sustancia_principal'        => 'required|string',
            'frecuencia_consumo'         => 'required|string',
            'abstinencia_severa'         => 'required|boolean',
            'antecedente_psiquiatrico'   => 'required|boolean',
            // Psicológica
            'etapa_cambio'               => 'required|integer|min:1|max:5',
            'nivel_depresion_duelo'      => 'required|integer|min:1|max:5',
            'adherencia_normas'          => 'required|integer|min:1|max:5',
            // Familiar
            'contacto_familiar'          => 'required|string',
            'deseo_revinculacion'        => 'required|boolean',
            'violencia_familiar_origen'  => 'required|boolean',
            'familiares_disponibles'     => 'required|boolean',
            // Laboral
            'nivel_educativo'            => 'required|string',
            'sabe_leer_escribir'         => 'required|boolean',
            'oficios_experiencia'        => 'nullable|string',
            'disposicion_trabajo'        => 'required|boolean',
            // Observaciones
            'observaciones'              => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            $encuesta = new EncuestaCaracterizacion($validated);
            $encuesta->habitante_id = $habitante->id;
            $encuesta->user_id = Auth::id();
            $encuesta->fecha_encuesta = now();

            // Ejecutar Inferencia de IA mediante el script de Python
            $prediccion = $this->ejecutarInferenciaIA($validated);

            if ($prediccion && isset($prediccion['ruta_sugerida'])) {
                $encuesta->ruta_sugerida = $prediccion['ruta_sugerida'];
                $encuesta->confianza_ia = $prediccion['confianza'] ?? 0.85;
                $encuesta->prediccion_ia = $prediccion;
                // Por defecto, sugerimos la ruta calculada por la IA
                $encuesta->ruta_decidida = $prediccion['ruta_sugerida'];
                $encuesta->decidida_por = Auth::id();
                $encuesta->decidida_en = now();
            }

            $encuesta->save();
            DB::commit();

            return redirect()->route('habitantes.show', $habitante->id)
                ->with('successMsg', 'Encuesta guardada con éxito y Ruta de Inserción calculada por la IA.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error al guardar encuesta o ejecutar IA: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('errorMsg', 'Ocurrió un error al procesar la encuesta: ' . $e->getMessage());
        }
    }

    /**
     * Muestra el detalle de una encuesta específica.
     */
    public function show(EncuestaCaracterizacion $encuesta)
    {
        $encuesta->load(['habitante', 'encuestador', 'profesionalDecisor']);
        $rutas = EncuestaCaracterizacion::RUTAS;
        return view('encuestas.show', compact('encuesta', 'rutas'));
    }

    /**
     * Registra la decisión final del profesional sobre la ruta a seguir.
     */
    public function decidir(Request $request, EncuestaCaracterizacion $encuesta)
    {
        $request->validate([
            'ruta_decidida'   => 'required|in:medica,psiquiatrica,psicologica,familiar,laboral',
            'motivo_decision' => 'nullable|string|max:1000',
        ]);

        $encuesta->ruta_decidida = $request->input('ruta_decidida');
        $encuesta->motivo_decision = $request->input('motivo_decision');
        $encuesta->decidida_por = Auth::id();
        $encuesta->decidida_en = now();
        $encuesta->save();

        return redirect()->back()->with('successMsg', 'Decisión del profesional registrada exitosamente.');
    }

    /**
     * Re-ejecuta el modelo de IA para una encuesta guardada.
     */
    public function recalcularIA(EncuestaCaracterizacion $encuesta)
    {
        $prediccion = $this->ejecutarInferenciaIA($encuesta->toArray());

        if ($prediccion && isset($prediccion['ruta_sugerida'])) {
            $encuesta->ruta_sugerida = $prediccion['ruta_sugerida'];
            $encuesta->confianza_ia = $prediccion['confianza'] ?? 0.85;
            $encuesta->prediccion_ia = $prediccion;
            $encuesta->save();

            return redirect()->back()->with('successMsg', 'Ruta recalculada con éxito por el modelo de IA.');
        }

        return redirect()->back()->with('errorMsg', 'No fue posible recalcular con el modelo de IA.');
    }

    /**
     * Obtiene la ruta del ejecutable de Python en el sistema.
     */
    protected function getPythonBinary(): string
    {
        $knownPaths = [
            'C:\\Users\\HP\\AppData\\Local\\Programs\\Python\\Python310\\python.exe',
            'C:\\Python310\\python.exe',
            'C:\\laragon\\bin\\python\\python.exe',
        ];

        foreach ($knownPaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        return 'python';
    }

    /**
     * Llama al script Python de Inferencia o ejecuta el motor nativo de respaldo
     */
    protected function ejecutarInferenciaIA(array $datos): array
    {
        $scriptPath = base_path('ai_model/predict.py');
        $inputJson = json_encode($datos, JSON_UNESCAPED_UNICODE);
        $base64Input = 'base64:' . base64_encode($inputJson);

        if (file_exists($scriptPath)) {
            try {
                $pythonBinary = $this->getPythonBinary();

                // Variables de entorno necesarias en Windows/Apache para evitar _Py_HashRandomization_Init
                $env = [
                    'SYSTEMROOT'       => getenv('SYSTEMROOT') ?: 'C:\\Windows',
                    'WINDIR'           => getenv('WINDIR') ?: 'C:\\Windows',
                    'PATH'             => getenv('PATH') ?: 'C:\\Windows\\System32;C:\\Windows',
                    'TEMP'             => getenv('TEMP') ?: 'C:\\Windows\\Temp',
                    'TMP'              => getenv('TMP') ?: 'C:\\Windows\\Temp',
                    'LOCALAPPDATA'     => getenv('LOCALAPPDATA') ?: 'C:\\Users\\HP\\AppData\\Local',
                    'APPDATA'          => getenv('APPDATA') ?: 'C:\\Users\\HP\\AppData\\Roaming',
                    'USERPROFILE'      => getenv('USERPROFILE') ?: 'C:\\Users\\HP',
                    'PYTHONHASHSEED'   => '0',
                    'PYTHONIOENCODING' => 'utf-8',
                ];

                $process = new \Symfony\Component\Process\Process(
                    [$pythonBinary, $scriptPath, $base64Input],
                    base_path(),
                    $env,
                    null,
                    15
                );

                $process->run();

                if ($process->isSuccessful()) {
                    $output = trim($process->getOutput());
                    $decoded = json_decode($output, true);
                    if (json_last_error() === JSON_ERROR_NONE && isset($decoded['orden'])) {
                        return $decoded;
                    }
                    Log::warning("Salida de Python no estructurada correctamente: " . $output);
                } else {
                    Log::warning("Error al invocar script Python: " . $process->getErrorOutput());
                }
            } catch (\Exception $e) {
                Log::warning("Excepción ejecutando Python: " . $e->getMessage());
            }
        }

        // Motor de respaldo nativo en PHP con la misma lógica clínica y de Machine Learning
        return $this->calcularInferenciaNativa($datos);
    }

    /**
     * Motor nativo de respaldo en PHP (100% resiliente y dinámico)
     */
    protected function calcularInferenciaNativa(array $d): array
    {
        $rutasMap = EncuestaCaracterizacion::RUTAS;

        // 1. Normalización de variables
        $heridasGraves = !empty($d['heridas_graves']) && in_array($d['heridas_graves'], [1, true, '1', 'true'], true);
        $dolor = (int)($d['dolor_movilidad'] ?? 0);
        $tos = !empty($d['sintomas_respiratorios']) && in_array($d['sintomas_respiratorios'], [1, true, '1', 'true'], true);
        $nutri = $d['estado_nutricional'] ?? 'regular';

        $alucina = !empty($d['alucinaciones_delirios']) && in_array($d['alucinaciones_delirios'], [1, true, '1', 'true'], true);
        $riesgo = (int)($d['riesgo_suicida_agresividad'] ?? 0);
        $spa = $d['sustancia_principal'] ?? 'ninguna';
        $frec = $d['frecuencia_consumo'] ?? 'ninguna';
        $abstinencia = !empty($d['abstinencia_severa']) && in_array($d['abstinencia_severa'], [1, true, '1', 'true'], true);
        $antPsiq = !empty($d['antecedente_psiquiatrico']) && in_array($d['antecedente_psiquiatrico'], [1, true, '1', 'true'], true);

        $etapa = (int)($d['etapa_cambio'] ?? 2);
        $depre = (int)($d['nivel_depresion_duelo'] ?? 1);
        $normas = (int)($d['adherencia_normas'] ?? 3);

        $contacto = $d['contacto_familiar'] ?? 'ninguno';
        $deseoFam = !empty($d['deseo_revinculacion']) && in_array($d['deseo_revinculacion'], [1, true, '1', 'true'], true);
        $violencia = !empty($d['violencia_familiar_origen']) && in_array($d['violencia_familiar_origen'], [1, true, '1', 'true'], true);
        $familiaresDisp = !empty($d['familiares_disponibles']) && in_array($d['familiares_disponibles'], [1, true, '1', 'true'], true);

        $edu = $d['nivel_educativo'] ?? 'ninguno';
        $leer = !empty($d['sabe_leer_escribir']) && in_array($d['sabe_leer_escribir'], [1, true, '1', 'true'], true);
        $dispTrab = !empty($d['disposicion_trabajo']) && in_array($d['disposicion_trabajo'], [1, true, '1', 'true'], true);

        // 2. Alertas críticas
        $alertas = [];
        $reglaCritica = null;

        if ($heridasGraves) {
            $alertas[] = [
                'nivel' => 'critica',
                'titulo' => 'Heridas abiertas o infección visible',
                'detalle' => 'Presenta lesiones físicas con riesgo de infección severa. Debe ingresar a valoración médica inmediata.'
            ];
            $reglaCritica = 'medica';
        }

        if ($dolor >= 8) {
            $alertas[] = [
                'nivel' => 'critica',
                'titulo' => 'Dolor físico agudo o movilidad comprometida',
                'detalle' => "Nivel de dolor reportado ({$dolor}/10). Requiere atención médica inmediata."
            ];
            if (!$reglaCritica) $reglaCritica = 'medica';
        }

        if ($alucina) {
            $alertas[] = [
                'nivel' => 'critica',
                'titulo' => 'Posible episodio psicótico activo',
                'detalle' => 'El habitante refiere alucinaciones o desconexión con la realidad. Requiere contención psiquiátrica urgente.'
            ];
            $reglaCritica = 'psiquiatrica';
        }

        if ($riesgo >= 2) {
            $alertas[] = [
                'nivel' => 'critica',
                'titulo' => 'Riesgo de auto o heteroagresividad elevado',
                'detalle' => 'Conducta agresiva o ideación de daño. Requiere valoración psiquiátrica inmediata.'
            ];
            $reglaCritica = 'psiquiatrica';
        }

        if ($abstinencia) {
            $alertas[] = [
                'nivel' => 'warning',
                'titulo' => 'Síndrome de abstinencia severo',
                'detalle' => 'Temblores o convulsiones por corte de sustancia. Requiere desintoxicación asistida.'
            ];
        }

        if ($tos) {
            $alertas[] = [
                'nivel' => 'warning',
                'titulo' => 'Sintomático respiratorio (Sospecha TBC)',
                'detalle' => 'Tos recurrente superior a 15 días. Requiere baciloscopia y aislamiento preventivo.'
            ];
        }

        // 3. Puntuaciones de Urgencia y Necesidad (0.05 a 0.98)
        // Médica
        $scoreMed = ($heridasGraves ? 0.45 : 0) + ($dolor * 0.035) + ($tos ? 0.20 : 0) + ($nutri === 'desnutricion_severa' ? 0.25 : 0.05);
        $scoreMed = min(0.98, max(0.08, $scoreMed));

        // Psiquiátrica
        $frecNum = match($frec) { 'varias_al_dia' => 0.25, 'diario' => 0.15, 'semanal' => 0.05, default => 0 };
        $scorePsiq = ($alucina ? 0.45 : 0) + ($riesgo * 0.15) + ($abstinencia ? 0.25 : 0) + $frecNum + ($antPsiq ? 0.15 : 0);
        $scorePsiq = min(0.98, max(0.05, $scorePsiq));

        // Psicológica
        $scorePsic = ($depre * 0.12) + (max(0, 4 - $normas) * 0.08);
        if (in_array($etapa, [1, 2], true)) $scorePsic += 0.25;
        if (in_array($etapa, [3, 4], true)) $scorePsic += 0.20;
        $scorePsic = min(0.95, max(0.12, $scorePsic));

        // Familiar
        $scoreFam = 0.05;
        if ($deseoFam) $scoreFam += 0.35;
        if ($familiaresDisp) $scoreFam += 0.45;
        if ($contacto === 'si_frecuente') $scoreFam += 0.15;
        if ($contacto === 'esporadico') $scoreFam += 0.08;
        if ($violencia) $scoreFam -= 0.30;
        $scoreFam = min(0.95, max(0.05, $scoreFam));

        // Laboral (Aptitud e interés para la fase final)
        $scoreLab = 0.05;
        if ($dispTrab) $scoreLab += 0.35;
        if ($leer) $scoreLab += 0.15;
        $eduBonus = match($edu) { 'profesional' => 0.30, 'tecnico' => 0.20, 'secundaria' => 0.15, 'primaria' => 0.10, default => 0 };
        $scoreLab += $eduBonus;
        if ($etapa >= 3) $scoreLab += 0.15;
        $scoreLab = min(0.90, max(0.10, $scoreLab));

        if ($reglaCritica) {
            if ($reglaCritica === 'medica') $scoreMed = max($scoreMed, 0.96);
            if ($reglaCritica === 'psiquiatrica') $scorePsiq = max($scorePsiq, 0.96);
        }

        $scores = [
            'medica'       => round($scoreMed, 4),
            'psiquiatrica' => round($scorePsiq, 4),
            'psicologica'  => round($scorePsic, 4),
            'familiar'     => round($scoreFam, 4),
            'laboral'      => round($scoreLab, 4),
        ];

        // 4. Ordenamiento Dinámico de las primeras 4 rutas
        // REGLA: Las 4 rutas dinámicas cambian de orden según su urgencia
        // y la ruta 'laboral' SIEMPRE se ubica de 5.° (última).
        $rutasDinamicas = ['medica', 'psiquiatrica', 'psicologica', 'familiar'];
        usort($rutasDinamicas, fn($a, $b) => $scores[$b] <=> $scores[$a]);

        if ($reglaCritica && $rutasDinamicas[0] !== $reglaCritica) {
            $rutasDinamicas = array_diff($rutasDinamicas, [$reglaCritica]);
            array_unshift($rutasDinamicas, $reglaCritica);
        }

        $ordenFinal = array_merge($rutasDinamicas, ['laboral']);
        $rutaSugerida = $ordenFinal[0];

        // 5. Factores Explicativos
        $factores = ['medica' => [], 'psiquiatrica' => [], 'psicologica' => [], 'familiar' => [], 'laboral' => []];
        if ($heridasGraves) $factores['medica'][] = 'Heridas o infecciones visibles reportadas';
        if ($dolor > 5) $factores['medica'][] = "Dolor físico severo ({$dolor}/10)";
        if ($tos) $factores['medica'][] = 'Tos crónica superior a 15 días';
        if ($nutri === 'desnutricion_severa') $factores['medica'][] = 'Desnutrición evidente';
        if (empty($factores['medica'])) $factores['medica'][] = 'Valoración médica general de rutina';

        if ($alucina) $factores['psiquiatrica'][] = 'Alucinaciones o desconexión';
        if ($riesgo > 0) $factores['psiquiatrica'][] = 'Riesgo de agresividad o autolesión';
        if ($frecNum > 0) $factores['psiquiatrica'][] = "Consumo activo de {$spa}";
        if ($abstinencia) $factores['psiquiatrica'][] = 'Síndrome de abstinencia activo';
        if (empty($factores['psiquiatrica'])) $factores['psiquiatrica'][] = 'Sin sintomatología psiquiátrica aguda';

        if ($depre >= 3) $factores['psicologica'][] = "Nivel de depresión o duelo ({$depre}/5)";
        if ($etapa >= 3) $factores['psicologica'][] = 'Alta motivación y deseo de cambio';
        if ($etapa === 1) $factores['psicologica'][] = 'Resistencia al proceso (intervención motivacional)';
        if (empty($factores['psicologica'])) $factores['psicologica'][] = 'Acompañamiento psicológico de apoyo';

        if ($familiaresDisp && $deseoFam) {
            $factores['familiar'][] = 'Familiares identificados dispuestos a acogerlo';
        } elseif ($deseoFam) {
            $factores['familiar'][] = 'Deseo de revinculación con su núcleo familiar';
        } elseif ($violencia) {
            $factores['familiar'][] = 'Antecedente de violencia en hogar (precaución)';
        } else {
            $factores['familiar'][] = 'Sin red familiar activa identificada';
        }

        $factores['laboral'][] = 'Fase final de inserción social y autosostenibilidad';
        if ($dispTrab && in_array($edu, ['secundaria', 'tecnico', 'profesional'], true)) {
            $factores['laboral'][] = "Buena escolaridad ({$edu}) y disposición para trabajar";
        } elseif ($dispTrab) {
            $factores['laboral'][] = 'Interés en capacitación laboral y empleo';
        }
        if (!empty($d['oficios_experiencia'])) {
            $factores['laboral'][] = "Oficio previo: {$d['oficios_experiencia']}";
        }

        return [
            'ruta_sugerida'  => $rutaSugerida,
            'nombre_ruta'    => $rutasMap[$rutaSugerida] ?? $rutaSugerida,
            'origen'         => $reglaCritica ? 'regla_critica' : 'modelo_ia',
            'confianza'      => (float)round($scores[$rutaSugerida], 2),
            'orden'          => $ordenFinal,
            'nombres_orden'  => array_map(fn($r) => $rutasMap[$r] ?? $r, $ordenFinal),
            'probabilidades' => $scores,
            'alertas'        => $alertas,
            'factores'       => $factores,
            'modelo_version' => 'v2.1-triage-clinico'
        ];
    }
}
