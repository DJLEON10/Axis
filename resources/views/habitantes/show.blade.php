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

                        <div class="card-header bg-secondary d-flex justify-content-between align-items-center">
                            <h3 class="mb-0">@yield('title')</h3>
                            <a href="{{ route('encuestas.create', $habitante->id) }}" class="btn btn-warning font-weight-bold shadow-sm">
                                <i class="fas fa-robot mr-1"></i> {{ isset($latestEncuesta) && $latestEncuesta ? 'Re-evaluar Ruta IA' : 'Encuesta / Ruta IA' }}
                            </a>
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

                                @if($linkedLocation)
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
                                                        @endphp
                                                        <div class="col-md mb-2">
                                                            <div class="card h-100 text-center border {{ $isFirst ? 'border-primary' : 'border-light' }} shadow-none" style="background: {{ $isFirst ? '#f4f8ff' : '#fafafa' }};">
                                                                <div class="card-body p-2">
                                                                    <div class="badge {{ $isFirst ? 'badge-primary' : 'badge-secondary' }} mb-2">
                                                                        Paso {{ $idx + 1 }}
                                                                    </div>
                                                                    <div class="mb-1" style="font-size: 1.5rem;">
                                                                        <i class="{{ $iconos[$rKey] ?? 'fas fa-circle' }}"></i>
                                                                    </div>
                                                                    <strong style="font-size: 0.85rem; display: block; min-height: 38px;">
                                                                        {{ $rutas[$rKey] ?? ucfirst($rKey) }}
                                                                    </strong>
                                                                    <div class="progress mt-2 mb-1" style="height: 4px;">
                                                                        <div class="progress-bar {{ $isFirst ? 'bg-primary' : 'bg-info' }}" style="width: {{ max(10, $urgencia) }}%"></div>
                                                                    </div>
                                                                    <small class="text-muted">{{ $urgencia }}% urgencia</small>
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

                                                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                                    <small class="text-muted">
                                                        <i class="fas fa-history mr-1"></i> Total de valoraciones realizadas a este habitante: <strong>{{ $encuestas->count() }}</strong>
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

                                @if($linkedLocation)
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
                                            var linkedLocation = @json($linkedLocation);
                                            var habitanteLabel = @json($habitante->nombre . ' ' . $habitante->apellido);
                                            var barrioLabel = @json($barrio ? $barrio->nombre : 'Sin barrio asignado');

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
                                            @if($linkedLocation)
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

@endsection