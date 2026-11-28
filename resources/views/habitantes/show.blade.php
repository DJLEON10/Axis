@extends('layouts.app')

@section('title', 'Datos Del Habitante de calle ' . $habitante->nombre .' ' .$habitante->apellido)
@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
        </div>
    </section>

    @include('layouts.partial.msg')

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">

                        <div class="card-header bg-secondary d-flex justify-content-between align-items-center flex-wrap">
                            <h3 class="mb-0">@yield('title')</h3>
                            <div class="mt-2 mt-md-0">
                                <a href="{{ route('habitantes.imprimir', $habitante->id) }}" target="_blank" class="btn btn-light btn-sm font-weight-bold shadow-sm mr-2">
                                    <i class="fas fa-print text-primary mr-1"></i> Imprimir Ficha PDF
                                </a>
                                <a href="{{ route('encuestas.create', $habitante->id) }}" class="btn btn-warning btn-sm font-weight-bold shadow-sm">
                                    <i class="fas fa-robot mr-1"></i> {{ isset($latestEncuesta) && $latestEncuesta ? 'Re-evaluar Ruta IA' : 'Encuesta / Ruta IA' }}
                                </a>
                            </div>
                        </div>

                        <div class="card-body">

                            {{-- ══ FOTO ══ --}}
                            <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12"
                                style="display: flex; justify-content:center">
                                <div class="form-group label-floating">
                                    @if($habitante->image)
                                    <img src="{{ asset('uploads/habitante/'.$habitante->image) }}"
                                        alt="{{ $habitante->nombre }}" width="150px">
                                    @else
                                    No hay imagen disponible.
                                    @endif
                                </div>
                            </div>

                            {{-- ══ DATOS DEL HABITANTE ══ --}}
                            <div class="row">
                                <div class="col-12">
                                    <div class="card-header" style="background-color:#70AADB; color:white;">
                                        <h4 class="title">Datos De Habitante</h4>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Nombre</label>
                                        <p class="cuadro">{{ $habitante->nombre }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Apellido</label>
                                        <p class="cuadro">{{ $habitante->apellido }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-md-4 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Tipo Documento</label>
                                        <p class="cuadro">{{ $habitante->tipoDocumento->nombre }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-md-4 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Número Documento</label>
                                        <p class="cuadro">{{ $habitante->numerodocumento }}</p>
                                    </div>
                                </div>

                                @if(!empty($linkedLocation))
                                <div class="col-12">
                                    <div class="card mt-2" style="border: 1px solid #bfe3ff; background: #f8fbff;">
                                        <div class="card-header" style="background-color:#d9efff; color:#0f4c81; font-weight: 700;">
                                            Dispositivo vinculado
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                                    <div class="form-group label-floating">
                                                        <label class="control-label">Usuario</label>
                                                        <p class="cuadro">{{ $linkedLocation['user_name'] ?? 'Sin usuario vinculado' }}</p>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                                    <div class="form-group label-floating">
                                                        <label class="control-label">Correo</label>
                                                        <p class="cuadro">{{ $linkedLocation['user_email'] ?? 'Sin correo' }}</p>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                                    <div class="form-group label-floating">
                                                        <label class="control-label">ID ubicación</label>
                                                        <p class="cuadro">#{{ $linkedLocation['id'] }}</p>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                                    <div class="form-group label-floating">
                                                        <label class="control-label">Estado</label>
                                                        <p class="cuadro">{{ $linkedLocation['is_active'] ? 'Activa' : 'Última ubicación guardada' }}</p>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                                    <div class="form-group label-floating">
                                                        <label class="control-label">Latitud</label>
                                                        <p class="cuadro">{{ number_format($linkedLocation['latitude'], 8) }}</p>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                                    <div class="form-group label-floating">
                                                        <label class="control-label">Longitud</label>
                                                        <p class="cuadro">{{ number_format($linkedLocation['longitude'], 8) }}</p>
                                                    </div>
                                                </div>

                                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                                    <div class="form-group label-floating">
                                                        <label class="control-label">Última actualización</label>
                                                        <p class="cuadro">{{ $linkedLocation['updated_at_human'] ?? 'Sin fecha' }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- ══════════════════════════════════════════════════════════════ --}}
                            {{-- ══ RUTA DE INSERCIÓN SOCIAL SUGERIDA POR INTELIGENCIA ARTIFICIAL ══ --}}
                            {{-- ══════════════════════════════════════════════════════════════ --}}
                            <div class="row mt-4 mb-3">
                                <div class="col-12">
                                    <div class="card card-outline card-primary shadow-sm" style="border-top: 4px solid #007bff;">
                                        <div class="card-header bg-white d-flex justify-content-between align-items-center">
                                            <h4 class="card-title text-primary font-weight-bold mb-0">
                                                <i class="fas fa-brain mr-2"></i>Ruta de Inserción Social (Modelo IA)
                                            </h4>
                                            <div>
                                                <a href="{{ route('encuestas.create', $habitante->id) }}" class="btn btn-primary btn-sm font-weight-bold shadow-sm">
                                                    <i class="fas fa-clipboard-list mr-1"></i> {{ $latestEncuesta ? 'Nueva Encuesta / Re-evaluar' : 'Aplicar Encuesta de Caracterización' }}
                                                </a>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            @if(!$latestEncuesta)
                                                <div class="text-center py-4">
                                                    <div class="mb-3">
                                                        <i class="fas fa-robot fa-3x text-muted"></i>
                                                    </div>
                                                    <h5 class="text-muted font-weight-bold">Aún no se ha generado la Ruta de Inserción para este habitante</h5>
                                                    <p class="text-muted max-w-md mx-auto" style="max-width: 600px;">
                                                        Diligencia la encuesta multidimensional de caracterización (médica, psiquiátrica, psicológica, familiar y laboral) para que el modelo de IA calcule la ruta prioritaria y el orden secuencial de atención.
                                                    </p>
                                                    <a href="{{ route('encuestas.create', $habitante->id) }}" class="btn btn-success btn-lg px-4 shadow">
                                                        <i class="fas fa-clipboard-check mr-2"></i> Iniciar Encuesta de Caracterización
                                                    </a>
                                                </div>
                                            @else
                                                @php
                                                    $p = $latestEncuesta->prediccion_ia;
                                                    $rutas = \App\Models\EncuestaCaracterizacion::RUTAS;
                                                    $iconos = \App\Models\EncuestaCaracterizacion::ICONOS_RUTAS;
                                                @endphp

                                                {{-- ══ CERTIFICACIÓN DE PROCESO CULMINADO AL 100% (EGRESO EXITOSO) ══ --}}
                                                @if($habitante->proceso_aprobado)
                                                    <div class="alert alert-warning border-warning shadow-sm p-3 mb-4" style="background: linear-gradient(135deg, #fff9e6 0%, #fff1c2 100%); border-left: 6px solid #f39c12 !important; border-radius: 8px;">
                                                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                                                            <div>
                                                                <h4 class="font-weight-bold text-dark mb-1">
                                                                    <i class="fas fa-trophy text-warning mr-2"></i>¡PROCESO CULMINADO Y APROBADO CON ÉXITO! (100%)
                                                                </h4>
                                                                <p class="mb-1 text-dark">
                                                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-double mr-1"></i>Egresado / Reinserción Social Certificada</span>
                                                                    &nbsp;·&nbsp;
                                                                    <strong>Aprobado por:</strong> {{ $habitante->aprobador?->name ?? 'Equipo Interdisciplinario' }}
                                                                    &nbsp;·&nbsp;
                                                                    <strong>Fecha:</strong> {{ optional($habitante->fecha_aprobacion)->format('d/m/Y h:i A') }}
                                                                </p>
                                                                @if($habitante->observacion_aprobacion)
                                                                    <p class="mb-0 text-muted font-italic small mt-2">
                                                                        <i class="fas fa-quote-left mr-1 text-warning"></i>{{ $habitante->observacion_aprobacion }}
                                                                    </p>
                                                                @endif
                                                            </div>
                                                            <div class="mt-2 mt-md-0 d-flex" style="gap: 8px;">
                                                                <a href="{{ route('habitantes.imprimir', $habitante->id) }}" target="_blank" class="btn btn-warning btn-sm font-weight-bold shadow-sm text-dark">
                                                                    <i class="fas fa-certificate mr-1"></i> Ficha con Certificado de Egreso
                                                                </a>
                                                                @if(Auth::user()->isAdmin())
                                                                    <form action="{{ route('habitantes.revertirAprobacion', $habitante->id) }}" method="POST" onsubmit="return confirm('¿Seguro de revertir la aprobación para reactivar seguimiento?');">
                                                                        @csrf
                                                                        <button type="submit" class="btn btn-outline-secondary btn-sm" title="Revertir aprobación y reactivar seguimiento">
                                                                            <i class="fas fa-undo"></i>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    {{-- BARRA DE AVANCE GLOBAL DEL CASO --}}
                                                    <div class="card p-3 mb-4 border shadow-none" style="background: #fdfefe; border-radius: 8px;">
                                                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap">
                                                            <div>
                                                                <span class="text-uppercase small font-weight-bold text-muted">Avance del Plan de Inserción:</span>
                                                                <h5 class="mb-0 font-weight-bold text-dark">
                                                                    {{ $habitante->rutas_completadas_count }} de 5 Rutas Completadas ({{ $habitante->porcentaje_avance }}%)
                                                                </h5>
                                                            </div>
                                                            <div>
                                                                @if($habitante->rutas_completadas_count == 5 || Auth::user()->isAdmin())
                                                                    <button type="button" class="btn btn-success btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalAprobarProceso">
                                                                        <i class="fas fa-award mr-1"></i> Aprobar y Certificar Egreso Exitoso (100%)
                                                                    </button>
                                                                @else
                                                                    <span class="badge badge-light border text-muted px-2 py-1">
                                                                        <i class="fas fa-lock mr-1"></i> Requiere completar las 5 rutas para certificar egreso
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                        <div class="progress" style="height: 12px; border-radius: 6px;">
                                                            <div class="progress-bar {{ $habitante->porcentaje_avance == 100 ? 'bg-success' : 'bg-primary' }} progress-bar-striped progress-bar-animated"
                                                                 role="progressbar" style="width: {{ max(4, $habitante->porcentaje_avance) }}%"
                                                                 aria-valuenow="{{ $habitante->porcentaje_avance }}" aria-valuemin="0" aria-valuemax="100">
                                                                {{ $habitante->porcentaje_avance }}%
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif

                                                {{-- Alertas críticas si existen --}}
                                                @if(!empty($p['alertas']))
                                                    @foreach ($p['alertas'] as $a)
                                                        <div class="alert alert-{{ ($a['nivel'] ?? '') === 'critica' ? 'danger' : 'warning' }} py-2 px-3 mb-3">
                                                            <strong><i class="fas fa-exclamation-triangle mr-1"></i> {{ $a['titulo'] }}:</strong> {{ $a['detalle'] }}
                                                        </div>
                                                    @endforeach
                                                @endif

                                                <div class="row align-items-center mb-4">
                                                    <div class="col-md-7">
                                                        <div class="p-3 rounded" style="background: #eef6ff; border-left: 4px solid #007bff;">
                                                            <span class="text-muted small text-uppercase font-weight-bold">1.ª Fase Prioritaria Recomendada:</span>
                                                            <h3 class="text-primary font-weight-bold mb-1 mt-1">
                                                                <i class="{{ $iconos[$latestEncuesta->ruta_sugerida] ?? 'fas fa-check' }} mr-2"></i>
                                                                {{ $rutas[$latestEncuesta->ruta_sugerida] ?? ucfirst($latestEncuesta->ruta_sugerida) }}
                                                                @if(($p['origen'] ?? '') === 'regla_critica')
                                                                    <span class="badge badge-danger ml-2" style="font-size: 0.75rem;">Triaje Crítico</span>
                                                                @else
                                                                    <span class="badge badge-success ml-2" style="font-size: 0.75rem;">IA Machine Learning</span>
                                                                @endif
                                                            </h3>
                                                            <p class="mb-0 text-muted small">
                                                                Evaluada el {{ optional($latestEncuesta->fecha_encuesta)->format('d/m/Y H:i') }} por {{ $latestEncuesta->encuestador?->name ?? 'Profesional' }}
                                                                · Certeza: <strong>{{ round(($latestEncuesta->confianza_ia ?? 0.85) * 100) }}%</strong>
                                                            </p>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-5 mt-3 mt-md-0">
                                                        <div class="p-3 border rounded bg-light">
                                                            <span class="text-muted small text-uppercase font-weight-bold">Ruta Decidida por el Profesional:</span>
                                                            <h5 class="text-success font-weight-bold mb-1 mt-1">
                                                                <i class="fas fa-user-check mr-1"></i>
                                                                {{ $rutas[$latestEncuesta->ruta_decidida] ?? 'Pendiente de definir' }}
                                                            </h5>
                                                            @if($latestEncuesta->motivo_decision)
                                                                <p class="mb-0 text-muted small text-truncate" title="{{ $latestEncuesta->motivo_decision }}">
                                                                    <em>"{{ $latestEncuesta->motivo_decision }}"</em>
                                                                </p>
                                                            @endif
                                                            <a href="{{ route('encuestas.show', $latestEncuesta->id) }}" class="btn btn-outline-primary btn-xs mt-2">
                                                                <i class="fas fa-eye mr-1"></i> Ver Resultados y Justificación
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- TIMELINE SECUENCIAL VISUAL DE LAS 5 RUTAS --}}
                                                <h6 class="font-weight-bold text-secondary mb-3">
                                                    <i class="fas fa-stream mr-1"></i> Secuencia Completa de Inserción Social Sugerida:
                                                </h6>

                                                <div class="row">
                                                    @foreach(($p['orden'] ?? ['medica', 'psiquiatrica', 'psicologica', 'familiar', 'laboral']) as $idx => $rKey)
                                                        @php
                                                            $urgencia = round(($p['probabilidades'][$rKey] ?? 0) * 100);
                                                            $isFirst = ($idx === 0);
                                                            $ultimaEv = $evoluciones->firstWhere('ruta', $rKey);
                                                            $estadoFase = $ultimaEv?->estado_fase ?? 'pendiente';
                                                        @endphp
                                                        <div class="col-md mb-2">
                                                            <div class="card h-100 text-center border {{ $isFirst ? 'border-primary' : 'border-light' }} shadow-none" style="background: {{ $isFirst ? '#f4f8ff' : '#fafafa' }};">
                                                                <div class="card-body p-2 d-flex flex-column justify-content-between">
                                                                    <div>
                                                                        <div class="badge {{ $isFirst ? 'badge-primary' : 'badge-secondary' }} mb-2">
                                                                            Paso {{ $idx + 1 }}
                                                                        </div>
                                                                        <div class="mb-1" style="font-size: 1.5rem;">
                                                                            <i class="{{ $iconos[$rKey] ?? 'fas fa-circle' }}"></i>
                                                                        </div>
                                                                        <strong style="font-size: 0.85rem; display: block; min-height: 38px;">
                                                                            {{ $rutas[$rKey] ?? ucfirst($rKey) }}
                                                                        </strong>
                                                                    </div>
                                                                    <div>
                                                                        <div class="progress mt-2 mb-1" style="height: 4px;">
                                                                            <div class="progress-bar {{ $isFirst ? 'bg-primary' : 'bg-info' }}" style="width: {{ max(10, $urgencia) }}%"></div>
                                                                        </div>
                                                                        <small class="text-muted d-block">{{ $urgencia }}% urgencia</small>
                                                                        <div class="mt-2">
                                                                            @if($estadoFase === 'completada')
                                                                                <span class="badge badge-success p-1" style="font-size: 0.72rem;"><i class="fas fa-check-circle mr-1"></i>Completada</span>
                                                                            @elseif($estadoFase === 'en_proceso')
                                                                                <span class="badge badge-primary p-1" style="font-size: 0.72rem;"><i class="fas fa-spinner fa-spin mr-1"></i>En Curso</span>
                                                                            @else
                                                                                <span class="badge badge-light border text-muted p-1" style="font-size: 0.72rem;"><i class="far fa-clock mr-1"></i>Pendiente</span>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if(!$loop->last)
                                                            <div class="col-auto d-none d-md-flex align-items-center px-0 text-muted">
                                                                <i class="fas fa-chevron-right"></i>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>

                                                {{-- ══ BITÁCORA DE INTERVENCIONES Y AVANCE DE FASES ══ --}}
                                                <div class="card mt-4 border shadow-none" style="background: #fafcff; border-radius: 8px;">
                                                    <div class="card-header bg-white d-flex justify-content-between align-items-center py-2">
                                                        <h6 class="font-weight-bold mb-0 text-dark">
                                                            <i class="fas fa-notes-medical text-primary mr-1"></i> Bitácora de Intervenciones y Avance de Fases
                                                        </h6>
                                                        <button type="button" class="btn btn-outline-success btn-xs font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalEvolucion">
                                                            <i class="fas fa-plus mr-1"></i> Registrar Intervención / Avance
                                                        </button>
                                                    </div>
                                                    <div class="card-body p-3">
                                                        @if($evoluciones->isEmpty())
                                                            <p class="text-muted small mb-0">
                                                                <i class="fas fa-info-circle mr-1 text-info"></i> Aún no se han registrado notas de seguimiento para este habitante.
                                                                Haz clic en <strong>"Registrar Intervención / Avance"</strong> para documentar atenciones médicas, desintoxicación, revinculación familiar o avances laborales.
                                                            </p>
                                                        @else
                                                            <div class="timeline timeline-inverse mb-0" style="font-size: 0.88rem;">
                                                                @foreach($evoluciones as $ev)
                                                                    <div>
                                                                        <i class="{{ $ev->icono_ruta }} bg-white" style="border: 1px solid #ced4da;"></i>
                                                                        <div class="timeline-item shadow-none border">
                                                                            <span class="time small text-muted"><i class="fas fa-clock mr-1"></i>{{ $ev->fecha_intervencion->format('d/m/Y H:i') }}</span>
                                                                            <h3 class="timeline-header font-weight-bold" style="font-size: 0.95rem;">
                                                                                <span class="text-primary">{{ $ev->nombre_ruta }}</span> &nbsp;—&nbsp;
                                                                                @if($ev->estado_fase === 'completada')
                                                                                    <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Completada</span>
                                                                                @elseif($ev->estado_fase === 'en_proceso')
                                                                                    <span class="badge badge-primary"><i class="fas fa-spinner fa-spin mr-1"></i>En Progreso</span>
                                                                                @else
                                                                                    <span class="badge badge-secondary">Pendiente</span>
                                                                                @endif
                                                                                <span class="font-weight-normal text-muted small ml-1">por {{ $ev->profesional?->name ?? 'Profesional' }}</span>
                                                                            </h3>
                                                                            <div class="timeline-body py-2 text-dark">
                                                                                {{ $ev->observaciones }}
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                                <div><i class="fas fa-check-circle bg-gray"></i></div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                                    <small class="text-muted">
                                                        <i class="fas fa-history mr-1"></i> Total de valoraciones de IA: <strong>{{ $encuestas->count() }}</strong> · Intervenciones en bitácora: <strong>{{ $evoluciones->count() }}</strong>
                                                    </small>
                                                    <a href="{{ route('encuestas.show', $latestEncuesta->id) }}" class="btn btn-info btn-sm">
                                                        <i class="fas fa-file-medical-alt mr-1"></i> Ver Informe Completo de la IA
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ══ DATOS DE UBICACIÓN ══ --}}
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card-header" style="background-color:#70AADB; color:white;">
                                        <h4 class="title">Datos De Ubicación</h4>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-md-4 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">País</label>
                                        <p class="cuadro">{{ $pais->nombre }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-md-4 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Departamento</label>
                                        <p class="cuadro">{{ $departamento->nombre }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-md-4 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Ciudad</label>
                                        <p class="cuadro">{{ $habitante->ciudad->nombre }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-md-4 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Comuna</label>
                                        <p class="cuadro">{{ $comuna ? $comuna->nombre : 'No asignada' }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-4 col-md-4 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Barrio</label>
                                        <p class="cuadro">{{ $barrio ? $barrio->nombre : 'No asignado' }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- ══ UBICACIÓN VINCULADA AL DISPOSITIVO ══ --}}
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card-header text-center" style="background-color:#70AADB; color:white;">
                                        <h4 class="title">Ubicación vinculada al dispositivo</h4>
                                    </div>
                                </div>

                                @if(!empty($linkedLocation))
                                <div class="col-lg-6 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Usuario vinculado</label>
                                        <p class="cuadro">{{ $linkedLocation['user_name'] ?? 'Sin usuario vinculado' }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Correo del usuario</label>
                                        <p class="cuadro">{{ $linkedLocation['user_email'] ?? 'Sin correo' }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">ID ubicación</label>
                                        <p class="cuadro">#{{ $linkedLocation['id'] }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Estado</label>
                                        <p class="cuadro">
                                            {{ $linkedLocation['is_active'] ? 'Activa' : 'Última ubicación guardada' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Dispositivo</label>
                                        <p class="cuadro">{{ $linkedLocation['device_name'] ?? 'Sin nombre' }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-3 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Última actualización</label>
                                        <p class="cuadro">{{ $linkedLocation['updated_at_human'] ?? 'Sin fecha' }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Latitud</label>
                                        <p class="cuadro">{{ number_format($linkedLocation['latitude'], 8) }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Longitud</label>
                                        <p class="cuadro">{{ number_format($linkedLocation['longitude'], 8) }}</p>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-sm-6 col-md-6 col-xs-12">
                                    <div class="form-group label-floating">
                                        <label class="control-label">Precisión</label>
                                        <p class="cuadro">±{{ number_format($linkedLocation['accuracy'], 0) }} m</p>
                                    </div>
                                </div>
                                @else
                                <div class="col-12">
                                    <div class="alert alert-warning" style="margin-top: 12px;">
                                        Este habitante todavía no tiene una ubicación vinculada.
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- ══ DESCRIPCIÓN ══ --}}
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card-header text-center" style="background-color:#70AADB; color:white;">
                                        <h4 class="title">Descripción</h4>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-sm-12 col-md-12 col-xs-12">
                                    <div class="form-group text-center mt-2">
                                        <p class="cuadro">{{ $habitante->descripcion }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- ══ MAPA — solo el barrio del habitante ══ --}}
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card-header text-center" style="background-color:#70AADB; color:white;">
                                        <h4 class="title">Localización</h4>
                                    </div>
                                </div>

                                <div class="col-12 mt-2">
                                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css" />
                                    <style>
                                        #mapBarrio {
                                            height: 450px;
                                            width: 100%;
                                            border-radius: 10px;
                                            overflow: hidden;
                                        }
                                    </style>

                                    <div id="mapBarrio"></div>

                                    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>
                                    <script>
                                        (function() {
                                            var map = L.map('mapBarrio').setView([8.2371, -73.3562], 15);
                                            var linkedLocation = @json($linkedLocation ?? null);
                                            var habitanteLabel = @json($habitante->nombre . ' ' . $habitante->apellido);
                                            var barrioLabel = @json(isset($barrio) && $barrio ? $barrio->nombre : 'Sin barrio asignado');

                                            function buildLocationPopup() {
                                                if (!linkedLocation) {
                                                    return '';
                                                }

                                                return '<b>' + habitanteLabel + '</b>' +
                                                    '<br>Ubicación vinculada' +
                                                    '<br>ID: #' + linkedLocation.id +
                                                    '<br>Estado: ' + (linkedLocation.is_active ? 'Activa' : 'Última ubicación guardada') +
                                                    '<br>Actualizada: ' + (linkedLocation.updated_at_human || 'Sin fecha');
                                            }

                                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                                attribution: '© OpenStreetMap contributors'
                                            }).addTo(map);

                                            @if($geojsonBarrio)
                                            var geojson = @json($geojsonBarrio);

                                            var capa = L.geoJSON(geojson, {
                                                style: {
                                                    color: '#1a6fc4',
                                                    weight: 2,
                                                    fillColor: '#3388ff',
                                                    fillOpacity: 0.5
                                                }
                                            }).addTo(map);

                                            // Centra el mapa automáticamente en el barrio y en la ubicación vinculada si existe
                                            var bounds = capa.getBounds();

                                            if (linkedLocation && linkedLocation.latitude !== null && linkedLocation.longitude !== null) {
                                                var marker = L.marker([linkedLocation.latitude, linkedLocation.longitude]).addTo(map);
                                                marker.bindPopup(buildLocationPopup()).openPopup();

                                                bounds.extend([linkedLocation.latitude, linkedLocation.longitude]);
                                            }

                                            map.fitBounds(bounds.pad(0.15));

                                            @else
                                            // Si no hay GeoJSON, muestra la ubicación vinculada o un marcador genérico en Ocaña
                                            @if(!empty($linkedLocation))
                                            L.marker([linkedLocation.latitude, linkedLocation.longitude])
                                                .addTo(map)
                                                .bindPopup(buildLocationPopup())
                                                .openPopup();
                                            map.setView([linkedLocation.latitude, linkedLocation.longitude], 16);
                                            @else
                                            L.marker([8.2371, -73.3562])
                                                .addTo(map)
                                                .bindPopup('<b>' + barrioLabel + '</b><br>Mapa no disponible para este barrio.')
                                                .openPopup();
                                            @endif
                                            @endif
                                        })();
                                    </script>
                                </div>
                            </div>
                            {{-- ══ FIN MAPA ══ --}}

                            {{-- ══ MAPA EN TIEMPO REAL DEL DISPOSITIVO ══ --}}
                            <div class="row mt-3">
                                <div class="col-12">
                                    <div class="card-header text-center" style="background-color:#70AADB; color:white;">
                                        <h4 class="title">Ubicación en tiempo real del dispositivo</h4>
                                    </div>
                                </div>

                                <div class="col-12 mt-2">
                                    <style>
                                        #mapDispositivo {
                                            height: 420px;
                                            width: 100%;
                                            border-radius: 10px;
                                            overflow: hidden;
                                        }
                                        .device-map-status {
                                            margin-bottom: 10px;
                                            padding: 10px 12px;
                                            border-radius: 8px;
                                            background: #eef6ff;
                                            color: #0f4c81;
                                            border-left: 4px solid #3b82f6;
                                            font-size: 14px;
                                            font-weight: 600;
                                        }
                                    </style>

                                    <div id="deviceMapStatus" class="device-map-status">
                                        ⏳ Esperando ubicación activa del dispositivo...
                                    </div>
                                    <div id="mapDispositivo"></div>

                                    <script>
                                        (function() {
                                            var linkedLocation = @json($linkedLocation);
                                            var mapStatusEl = document.getElementById('deviceMapStatus');
                                            var mapEl = document.getElementById('mapDispositivo');

                                            if (!linkedLocation || !linkedLocation.user_id || !mapEl) {
                                                if (mapStatusEl) {
                                                    mapStatusEl.textContent = 'Este habitante no tiene un dispositivo vinculado para mostrar en tiempo real.';
                                                    mapStatusEl.style.background = '#fef3c7';
                                                    mapStatusEl.style.color = '#92400e';
                                                    mapStatusEl.style.borderLeftColor = '#f59e0b';
                                                }
                                                return;
                                            }

                                            var liveMap = L.map('mapDispositivo').setView([linkedLocation.latitude, linkedLocation.longitude], 16);
                                            var liveMarker = null;
                                            var liveCircle = null;
                                            var refreshTimer = null;
                                            var apiUrl = '/api/locations/user/' + encodeURIComponent(linkedLocation.user_id);

                                            function setStatus(message, tone) {
                                                if (!mapStatusEl) {
                                                    return;
                                                }

                                                mapStatusEl.textContent = message;
                                                mapStatusEl.style.background = tone === 'error' ? '#fee2e2' : tone === 'warning' ? '#fef3c7' : tone === 'ok' ? '#dcfce7' : '#eef6ff';
                                                mapStatusEl.style.color = tone === 'error' ? '#991b1b' : tone === 'warning' ? '#92400e' : tone === 'ok' ? '#14532d' : '#0f4c81';
                                                mapStatusEl.style.borderLeftColor = tone === 'error' ? '#ef4444' : tone === 'warning' ? '#f59e0b' : tone === 'ok' ? '#10b981' : '#3b82f6';
                                            }

                                            function bindLiveMarker(location) {
                                                var lat = Number(location.latitude);
                                                var lng = Number(location.longitude);
                                                var accuracy = Math.max(0, Number(location.accuracy) || 0);
                                                var liveUserName = location.user_name || linkedLocation.user_name || 'Dispositivo';

                                                if (!isFinite(lat) || !isFinite(lng)) {
                                                    return;
                                                }

                                                var popupHtml = '<b>' + liveUserName + '</b>' +
                                                    '<br>ID ubicación: #' + (location.id || linkedLocation.id) +
                                                    '<br>Estado: ' + (location.is_active ? 'Activo' : 'Última ubicación guardada') +
                                                    '<br>Actualizado: ' + (location.updated_at || linkedLocation.updated_at_human || 'Sin fecha');

                                                if (!liveMarker) {
                                                    liveMarker = L.marker([lat, lng]).addTo(liveMap);
                                                    liveCircle = L.circle([lat, lng], {
                                                        radius: accuracy,
                                                        color: '#2563eb',
                                                        weight: 1,
                                                        fillColor: '#93c5fd',
                                                        fillOpacity: 0.18
                                                    }).addTo(liveMap);
                                                } else {
                                                    liveMarker.setLatLng([lat, lng]);
                                                    liveCircle.setLatLng([lat, lng]);
                                                    liveCircle.setRadius(accuracy);
                                                }

                                                liveMarker.bindPopup(popupHtml);
                                                liveMap.setView([lat, lng], 16);
                                            }

                                            function refreshLiveLocation() {
                                                fetch(apiUrl, {
                                                    headers: {
                                                        'Accept': 'application/json'
                                                    }
                                                })
                                                .then(function(response) {
                                                    if (!response.ok) {
                                                        throw new Error('HTTP ' + response.status);
                                                    }

                                                    return response.json();
                                                })
                                                .then(function(payload) {
                                                    if (payload && payload.success && payload.data) {
                                                        payload.data.user_name = payload.user_name || linkedLocation.user_name;
                                                        bindLiveMarker(payload.data);
                                                        setStatus('📡 ' + (payload.user_name || linkedLocation.user_name || 'Dispositivo') + ' activo y actualizándose en tiempo real', 'ok');
                                                    } else {
                                                        setStatus('El dispositivo no tiene ubicación activa en este momento.', 'warning');
                                                    }
                                                })
                                                .catch(function() {
                                                    if (liveMarker) {
                                                        setStatus('Sin señal activa. Se muestra la última ubicación conocida.', 'warning');
                                                        liveMap.setView([linkedLocation.latitude, linkedLocation.longitude], 16);
                                                        return;
                                                    }

                                                    setStatus('No fue posible consultar la ubicación en tiempo real.', 'error');
                                                });
                                            }

                                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                                attribution: '© OpenStreetMap contributors'
                                            }).addTo(liveMap);

                                            bindLiveMarker(linkedLocation);
                                            setStatus('📡 Cargando ubicación en tiempo real...', 'info');
                                            refreshLiveLocation();

                                            refreshTimer = setInterval(refreshLiveLocation, 5000);

                                            window.addEventListener('beforeunload', function() {
                                                if (refreshTimer) {
                                                    clearInterval(refreshTimer);
                                                }
                                            });
                                        })();
                                    </script>
                                </div>
                            </div>
                            {{-- ══ FIN MAPA EN TIEMPO REAL DEL DISPOSITIVO ══ --}}

                        </div>{{-- card-body --}}

                        <div class="card-footer">
                            <div class="row">
                                <div class="col-lg-2 col-xs-4">
                                    <a href="{{ route('habitantes.index') }}"
                                        class="btn btn-danger btn-block btn-flat">Atrás</a>
                                </div>
                            </div>
                        </div>

                    </div>{{-- card --}}
                </div>
            </div>
        </div>
    </section>
</div>

{{-- ══ MODAL PARA REGISTRAR INTERVENCIÓN / AVANCE DE FASE ══ --}}
<div class="modal fade" id="modalEvolucion" tabindex="-1" role="dialog" aria-labelledby="modalEvolucionLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('habitantes.evolucion.store', $habitante->id) }}">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold" id="modalEvolucionLabel">
                        <i class="fas fa-notes-medical mr-2"></i>Registrar Intervención / Avance
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Fase de la Ruta <span class="text-danger">*</span></label>
                        <select name="ruta" class="form-control" required>
                            @foreach(\App\Models\EncuestaCaracterizacion::RUTAS as $rK => $rN)
                                <option value="{{ $rK }}" {{ isset($latestEncuesta) && $latestEncuesta->ruta_sugerida == $rK ? 'selected' : '' }}>
                                    {{ $rN }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Estado del Avance <span class="text-danger">*</span></label>
                        <select name="estado_fase" class="form-control" required>
                            <option value="en_proceso">En Progreso / En Curso</option>
                            <option value="completada">Completada / Fase Superada con Éxito</option>
                            <option value="pendiente">Pendiente / En Espera</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Detalle de la Intervención / Observaciones <span class="text-danger">*</span></label>
                        <textarea name="observaciones" rows="4" class="form-control" placeholder="Ej: Se coordinó valoración con centro de salud; curación de lesiones y entrega de fórmula médica..." required></textarea>
                        <small class="text-muted">Describe las acciones ejecutadas por el equipo interdisciplinario.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">
                        <i class="fas fa-save mr-1"></i> Guardar en Bitácora
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ══ MODAL DE APROBACIÓN Y CERTIFICACIÓN DE EGRESO EXITOSO (100%) ══ --}}
<div class="modal fade" id="modalAprobarProceso" tabindex="-1" role="dialog" aria-labelledby="modalAprobarProcesoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <form method="POST" action="{{ route('habitantes.aprobarProceso', $habitante->id) }}">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title font-weight-bold" id="modalAprobarProcesoLabel">
                        <i class="fas fa-trophy mr-2 text-warning"></i>Certificar Culminación Exitosa (100%)
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success py-2 px-3 mb-3">
                        <i class="fas fa-info-circle mr-1"></i>
                        Esta acción certifica formalmente que <strong>{{ $habitante->nombre }} {{ $habitante->apellido }}</strong> ha cumplido las metas establecidas en las 5 rutas de reinserción social.
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Concepto Técnico / Observación de Egreso <span class="text-danger">*</span></label>
                        <textarea name="observacion_aprobacion" rows="4" class="form-control" 
                                  placeholder="Ej: El ciudadano cumplió a cabalidad con su tratamiento médico, proceso psiquiátrico de estabilización, revinculación familiar efectiva e inserción en programa de capacitación laboral productiva..." required></textarea>
                        <small class="text-muted">Este concepto aparecerá en la Ficha Técnica y Certificado Oficial de Egreso.</small>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-muted small">Profesional que emite la certificación:</label>
                        <p class="mb-0 font-weight-bold text-dark">{{ Auth::user()->name }} ({{ Auth::user()->nombre_rol }})</p>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success font-weight-bold">
                        <i class="fas fa-check-circle mr-1"></i> Confirmar y Emitir Certificación
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection