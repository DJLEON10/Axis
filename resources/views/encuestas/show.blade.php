@extends('layouts.app')

@section('title', 'Resultado de Encuesta y Ruta de Inserción IA')

@section('content')
@php
    $p = $encuesta->prediccion_ia;
    $rutas = \App\Models\EncuestaCaracterizacion::RUTAS;
    $iconos = \App\Models\EncuestaCaracterizacion::ICONOS_RUTAS;
@endphp

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <i class="fas fa-route text-primary mr-2"></i>Ruta de Inserción Social
                    </h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('habitantes.show', $encuesta->habitante_id) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Volver a la Ficha del Habitante
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('layouts.partial.msg')

    <section class="content pb-4">
        <div class="container-fluid">

            {{-- ══ ALERTAS CRÍTICAS DE TRIAGE ══ --}}
            @if(!empty($p['alertas']))
                @foreach ($p['alertas'] as $a)
                    <div class="alert alert-{{ ($a['nivel'] ?? '') === 'critica' ? 'danger' : 'warning' }} shadow-sm">
                        <h5 class="alert-heading font-weight-bold mb-1">
                            <i class="fas fa-exclamation-triangle mr-2"></i>{{ $a['titulo'] }}
                        </h5>
                        <p class="mb-0">{{ $a['detalle'] }}</p>
                    </div>
                @endforeach
            @endif

            <div class="row">
                {{-- ══ PANEL IZQUIERDO: RUTA SUGERIDA POR LA IA Y PROGRESION ══ --}}
                <div class="col-lg-7">
                    <div class="card card-primary card-outline shadow-sm mb-4">
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                            <h5 class="card-title font-weight-bold text-primary mb-0">
                                <i class="fas fa-robot mr-2"></i>Ruta de Atención Sugerida por la IA
                            </h5>
                            <form action="{{ route('encuestas.recalcular', $encuesta->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary btn-xs" title="Recalcular con el modelo">
                                    <i class="fas fa-sync-alt mr-1"></i> Recalcular
                                </button>
                            </form>
                        </div>
                        <div class="card-body">
                            @if(!$p)
                                <p class="text-muted mb-0">No se encontraron datos de predicción para esta encuesta.</p>
                            @else
                                <div class="p-3 mb-4 rounded" style="background: #eef6ff; border-left: 5px solid #007bff;">
                                    <span class="text-uppercase text-muted font-weight-bold small">1.ª Fase Prioritaria Recomendada</span>
                                    <h2 class="h4 text-primary font-weight-bold mt-1 mb-1">
                                        <i class="{{ $iconos[$p['ruta_sugerida']] ?? 'fas fa-check' }} mr-2"></i>
                                        {{ $rutas[$p['ruta_sugerida']] ?? ucfirst($p['ruta_sugerida']) }}
                                        @if(($p['origen'] ?? '') === 'regla_critica')
                                            <span class="badge badge-danger ml-2" style="font-size: 0.75rem;">Triaje Crítico</span>
                                        @else
                                            <span class="badge badge-success ml-2" style="font-size: 0.75rem;">Modelo Machine Learning</span>
                                        @endif
                                    </h2>
                                    <small class="text-muted">
                                        Nivel de certeza / confianza: <strong>{{ round(($p['confianza'] ?? 0.85) * 100) }}%</strong>
                                    </small>
                                </div>

                                {{-- ORDEN SECUENCIAL COMPLETO --}}
                                <h6 class="font-weight-bold text-secondary mb-3">
                                    <i class="fas fa-list-ol mr-1"></i> Secuencia Óptima de Intervención:
                                </h6>

                                @foreach(($p['orden'] ?? []) as $index => $rutaKey)
                                    @php
                                        $prob = round(($p['probabilidades'][$rutaKey] ?? 0) * 100);
                                        $esPrimera = ($index === 0);
                                    @endphp
                                    <div class="card mb-2 border {{ $esPrimera ? 'border-primary' : 'border-light' }} shadow-none">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="font-weight-bold {{ $esPrimera ? 'text-primary' : 'text-dark' }}">
                                                    {{ $index + 1 }}.° <i class="{{ $iconos[$rutaKey] ?? 'fas fa-circle' }} mx-1"></i> {{ $rutas[$rutaKey] ?? ucfirst($rutaKey) }}
                                                    @if($rutaKey === 'laboral')
                                                        <span class="badge badge-pill badge-secondary ml-1 small">Fase Final de Inserción</span>
                                                    @endif
                                                </span>
                                                <span class="badge {{ $esPrimera ? 'badge-primary' : 'badge-light' }} p-1 font-weight-bold">
                                                    {{ $prob }}% urgencia
                                                </span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar {{ $esPrimera ? 'bg-primary' : 'bg-info' }}" style="width: {{ max(5, $prob) }}%"></div>
                                            </div>

                                            @if(!empty($p['factores'][$rutaKey]))
                                                <ul class="text-muted small mb-0 mt-2 pl-3">
                                                    @foreach($p['factores'][$rutaKey] as $f)
                                                        <li>{{ $f }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach

                                <div class="text-right mt-3">
                                    <small class="text-muted">
                                        Modelo de IA: <strong>{{ $p['modelo_version'] ?? 'v1.0' }}</strong> · Axis Triage System
                                    </small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ══ PANEL DERECHO: DECISIÓN DEL PROFESIONAL ══ --}}
                <div class="col-lg-5">
                    <div class="card card-outline card-success shadow-sm mb-4">
                        <div class="card-header bg-white">
                            <h5 class="card-title font-weight-bold text-success mb-0">
                                <i class="fas fa-user-check mr-2"></i>Decisión del Profesional
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($encuesta->ruta_decidida)
                                <div class="alert alert-light border-success p-3 mb-3">
                                    <div class="text-muted small">Ruta actualmente asignada:</div>
                                    <div class="h5 font-weight-bold text-success mb-1">
                                        <i class="{{ $iconos[$encuesta->ruta_decidida] ?? 'fas fa-check' }} mr-1"></i>
                                        {{ $rutas[$encuesta->ruta_decidida] ?? ucfirst($encuesta->ruta_decidida) }}
                                    </div>
                                    <div class="small text-muted">
                                        Definida por: <strong>{{ $encuesta->profesionalDecisor?->name ?? 'Profesional' }}</strong>
                                        el {{ optional($encuesta->decidida_en)->format('d/m/Y H:i') }}
                                    </div>
                                    @if($encuesta->motivo_decision)
                                        <div class="mt-2 pt-2 border-top text-dark small">
                                            <strong>Justificación:</strong> {{ $encuesta->motivo_decision }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <form method="POST" action="{{ route('encuestas.decidir', $encuesta->id) }}">
                                @csrf
                                <div class="form-group">
                                    <label class="font-weight-bold">Ruta Inicial a Ejecutar <span class="text-danger">*</span></label>
                                    <select name="ruta_decidida" class="form-control" required>
                                        <option value="">-- Seleccionar Ruta --</option>
                                        @foreach($rutas as $key => $label)
                                            <option value="{{ $key }}" {{ old('ruta_decidida', $encuesta->ruta_decidida ?? $encuesta->ruta_sugerida) == $key ? 'selected' : '' }}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="font-weight-bold">Justificación Profesional / Criterio</label>
                                    <textarea name="motivo_decision" rows="4" class="form-control" placeholder="Indique observaciones clínicas o de terreno, especialmente si difiere de la sugerencia del modelo...">{{ old('motivo_decision', $encuesta->motivo_decision) }}</textarea>
                                </div>

                                <button type="submit" class="btn btn-success btn-block shadow-sm">
                                    <i class="fas fa-check-circle mr-1"></i> Registrar / Actualizar Decisión
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- RESUMEN DEL HABITANTE --}}
                    <div class="card card-outline card-secondary shadow-sm">
                        <div class="card-header bg-white">
                            <h6 class="font-weight-bold mb-0">Ficha del Habitante</h6>
                        </div>
                        <div class="card-body small">
                            <p class="mb-1"><strong>Nombre:</strong> {{ $encuesta->habitante->nombre }} {{ $encuesta->habitante->apellido }}</p>
                            <p class="mb-1"><strong>Documento:</strong> {{ $encuesta->habitante->numerodocumento }}</p>
                            <p class="mb-1"><strong>Fecha Encuesta:</strong> {{ optional($encuesta->fecha_encuesta)->format('d/m/Y H:i') }}</p>
                            <p class="mb-1"><strong>Encuestador:</strong> {{ $encuesta->encuestador?->name ?? 'N/A' }}</p>
                            <p class="mb-0"><strong>Tiempo en Calle:</strong> {{ str_replace('_', ' ', ucfirst($encuesta->tiempo_en_calle)) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ══ ACORDEÓN: RESPUESTAS COMPLETAS DE LA ENCUESTA ══ --}}
            <div class="card card-outline card-dark shadow-sm mt-3">
                <div class="card-header bg-light">
                    <h5 class="card-title font-weight-bold text-dark mb-0">
                        <i class="fas fa-tasks mr-2"></i>Detalle de Respuestas de la Encuesta
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <h6 class="font-weight-bold text-danger border-bottom pb-1"><i class="fas fa-heartbeat mr-1"></i> Médica</h6>
                            <p class="small mb-1"><strong>Heridas graves:</strong> {{ $encuesta->heridas_graves ? 'Sí (Abiertas/Infectadas)' : 'No' }}</p>
                            <p class="small mb-1"><strong>Dolor / Dificultad motriz:</strong> {{ $encuesta->dolor_movilidad }} / 10</p>
                            <p class="small mb-1"><strong>Síntomas respiratorios:</strong> {{ $encuesta->sintomas_respiratorios ? 'Tos crónica > 15 días' : 'No' }}</p>
                            <p class="small mb-1"><strong>Estado nutricional:</strong> {{ ucfirst($encuesta->estado_nutricional) }}</p>
                            <p class="small mb-0"><strong>Enfermedades crónicas:</strong> {{ $encuesta->enfermedades_cronicas ?: 'Ninguna reportada' }}</p>
                        </div>

                        <div class="col-md-4 mb-3">
                            <h6 class="font-weight-bold text-warning border-bottom pb-1" style="color: #b37400 !important;"><i class="fas fa-brain mr-1"></i> Psiquiátrica</h6>
                            <p class="small mb-1"><strong>Alucinaciones/Delirios:</strong> {{ $encuesta->alucinaciones_delirios ? 'Sí' : 'No' }}</p>
                            <p class="small mb-1"><strong>Riesgo Agresividad/Suicida:</strong> Nivel {{ $encuesta->riesgo_suicida_agresividad }} / 3</p>
                            <p class="small mb-1"><strong>Sustancia Principal:</strong> {{ ucfirst($encuesta->sustancia_principal) }}</p>
                            <p class="small mb-1"><strong>Frecuencia de Consumo:</strong> {{ str_replace('_', ' ', ucfirst($encuesta->frecuencia_consumo)) }}</p>
                            <p class="small mb-0"><strong>Crisis Abstinencia:</strong> {{ $encuesta->abstinencia_severa ? 'Sí' : 'No' }}</p>
                        </div>

                        <div class="col-md-4 mb-3">
                            <h6 class="font-weight-bold text-info border-bottom pb-1"><i class="fas fa-comments mr-1"></i> Psicológica</h6>
                            <p class="small mb-1"><strong>Etapa de Cambio:</strong> {{ $encuesta->etapa_cambio }} / 5 (Modelo Prochaska)</p>
                            <p class="small mb-1"><strong>Depresión / Duelo:</strong> {{ $encuesta->nivel_depresion_duelo }} / 5</p>
                            <p class="small mb-0"><strong>Adherencia a Normas:</strong> {{ $encuesta->adherencia_normas }} / 5</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="font-weight-bold text-primary border-bottom pb-1"><i class="fas fa-users mr-1"></i> Familiar</h6>
                            <p class="small mb-1"><strong>Contacto Familiar:</strong> {{ ucfirst($encuesta->contacto_familiar) }}</p>
                            <p class="small mb-1"><strong>Deseo de Revinculación:</strong> {{ $encuesta->deseo_revinculacion ? 'Sí' : 'No' }}</p>
                            <p class="small mb-1"><strong>Expulsión por Violencia Familiar:</strong> {{ $encuesta->violencia_familiar_origen ? 'Sí' : 'No' }}</p>
                            <p class="small mb-0"><strong>Familiares Disponibles:</strong> {{ $encuesta->familiares_disponibles ? 'Sí' : 'No' }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <h6 class="font-weight-bold text-success border-bottom pb-1"><i class="fas fa-briefcase mr-1"></i> Laboral / Inserción Social</h6>
                            <p class="small mb-1"><strong>Nivel Educativo:</strong> {{ ucfirst($encuesta->nivel_educativo) }}</p>
                            <p class="small mb-1"><strong>Sabe Leer y Escribir:</strong> {{ $encuesta->sabe_leer_escribir ? 'Sí' : 'No' }}</p>
                            <p class="small mb-1"><strong>Interés en Trabajar / Capacitarse:</strong> {{ $encuesta->disposicion_trabajo ? 'Sí' : 'No' }}</p>
                            <p class="small mb-0"><strong>Oficios Previos:</strong> {{ $encuesta->oficios_experiencia ?: 'Sin registrar' }}</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection

