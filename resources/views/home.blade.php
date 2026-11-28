@extends('layouts.app')

@section('content')

<style>
    /* ── Tarjetas de estadísticas ── */
    .home-map-card {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 24px rgba(0,0,0,.08);
        background: #fff;
    }
    .home-map-header { padding: 16px 20px 0; }
    .home-map-header h2 { margin: 0 0 4px; font-size: 18px; font-weight: 600; }
    .home-map-header p  { margin: 0 0 12px; color: #666; font-size: 13px; }

    /* ── Mapas ── */
    #map, #mapBarrios { height: 420px; width: 100%; }
    #mapUbicacion     { height: 300px; width: 100%; }

    /* ── Panel de ubicación ── */
    .home-location-panel {
        display: flex; gap: 12px; flex-wrap: wrap; padding: 0 20px 16px;
    }
    .home-location-status {
        flex: 1; min-width: 240px;
        background: #eef6ff; color: #0f4c81;
        border-left: 4px solid #3b82f6;
        padding: 12px 14px; border-radius: 10px; font-size: 14px; line-height: 1.45;
    }
    .home-location-actions { display: flex; gap: 10px; align-items: flex-start; }
    .home-location-btn {
        border: none; border-radius: 10px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: #fff; padding: 10px 14px; font-weight: 600; white-space: nowrap;
    }

    /* ── Dispositivos activos ── */
    .home-active-devices-panel {
        margin: 0 20px 16px; background: #fff;
        border: 1px solid #dbeafe; border-radius: 12px;
        box-shadow: 0 8px 24px rgba(0,0,0,.06); padding: 14px 16px;
    }
    .home-active-devices-header {
        display: flex; justify-content: space-between;
        align-items: flex-start; gap: 12px; margin-bottom: 12px;
    }
    .home-active-devices-header h3 { margin: 0 0 4px; font-size: 16px; font-weight: 700; color: #0f4c81; }
    .home-active-devices-header p  { margin: 0; color: #6b7280; font-size: 13px; line-height: 1.45; }
    .home-active-device-count {
        flex-shrink: 0; padding: 8px 12px; border-radius: 999px;
        background: #eef6ff; color: #0f4c81; border-left: 4px solid #3b82f6;
        font-weight: 700; font-size: 13px; white-space: nowrap;
    }
    .home-active-device-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 10px;
    }
    .home-active-device-item {
        width: 100%; border: 1px solid #e5eefc;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        border-radius: 10px; padding: 12px 14px;
        text-align: left; cursor: pointer;
        transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
    }
    .home-active-device-item:hover {
        transform: translateY(-1px); border-color: #bfdbfe;
        box-shadow: 0 6px 16px rgba(15,76,129,.12);
    }
    .home-active-device-top {
        display: flex; justify-content: space-between;
        align-items: flex-start; gap: 10px;
    }
    .home-active-device-name { margin: 0; font-size: 14px; font-weight: 700; color: #111827; }
    .home-active-device-badge {
        display: inline-flex; align-items: center;
        padding: 5px 9px; border-radius: 999px;
        background: #dcfce7; color: #166534;
        font-size: 12px; font-weight: 700; white-space: nowrap;
    }
    .home-active-device-meta { margin-top: 8px; color: #4b5563; font-size: 12px; line-height: 1.45; }
    .home-active-device-empty {
        padding: 12px 14px; border: 1px dashed #cbd5e1;
        border-radius: 10px; color: #64748b; background: #f8fafc; font-size: 13px;
    }

    /* ── Gráfica ── */
    .home-chart-card  { max-width: 760px; margin: 20px auto 0; }
    .home-chart-wrap  { height: 250px; padding: 0 20px 20px; }
    #graficoComunas   { width: 100% !important; height: 100% !important; }

    /* ── Marcador GPS animado ── */
    .axis-device-marker          { position: relative; width: 34px; height: 34px; }
    .axis-device-marker__pulse   {
        position: absolute; inset: 0; border-radius: 50%;
        background: rgba(37,99,235,0.18); border: 2px solid rgba(29,78,216,0.35);
        animation: axisPulse 1.6s ease-in-out infinite;
    }
    .axis-device-marker__dot {
        position: absolute; left: 50%; top: 50%;
        width: 14px; height: 14px; margin-left: -7px; margin-top: -7px;
        border-radius: 50%; background: #1d4ed8; border: 2px solid #fff;
        box-shadow: 0 0 0 6px rgba(96,165,250,0.25), 0 4px 10px rgba(29,78,216,0.35);
    }
    @keyframes axisPulse {
        0%,100% { transform: scale(1);    opacity: 0.9; }
        50%      { transform: scale(1.25); opacity: 0.55; }
    }

    /* ══════════════════════════════
       RESPONSIVE — solo móvil
    ══════════════════════════════ */
    @media (max-width: 767px) {

        /* Mapas más cortos en móvil */
        #map, #mapBarrios { height: 260px; }
        #mapUbicacion     { height: 220px; }

        /* Gráfica */
        .home-chart-card { max-width: 100%; margin-top: 12px; }
        .home-chart-wrap { height: 200px; }

        /* Los dos mapas superiores apilados */
        .mapas-row > .col-lg-6 { width: 100%; max-width: 100%; flex: 0 0 100%; margin-bottom: 16px; }

        /* Panel de dispositivos */
        .home-active-devices-panel  { margin: 0 8px 12px; }
        .home-active-devices-header { flex-direction: column; }
        .home-active-device-count   { align-self: flex-start; }
        .home-active-device-list    { grid-template-columns: 1fr; }

        /* Panel de estado GPS */
        .home-location-panel    { padding: 0 12px 12px; flex-direction: column; }
        .home-location-btn      { width: 100%; text-align: center; }

        /* Header del mapa */
        .home-map-header h2 { font-size: 15px; }
        .home-map-header p  { font-size: 12px; }

        /* Tarjetas stat: 2 columnas en móvil (ya lo hace Bootstrap con col-6) */
        .small-box h3 { font-size: 1.6rem; }
    }
</style>

<div class="content-wrapper completo">
    <div class="content-header titular">
        <div class="container-fluid"></div>
    </div>

    <section class="content">
        <div class="container-fluid">

            {{-- ── Tarjetas de estadísticas ── --}}
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box targeticas">
                        <div class="inner">
                            <h3>{{$totalu}}</h3>
                            <p>Total de administradores</p>
                        </div>
                        <div class="icon"><i class="ion ion-bag"></i></div>
                        <div style="display:flex;">
                            <a href="{{ route('users.index') }}" class="small-box-footer stat-info-btn">Mas informacion <i class="fas fa-arrow-circle-right"></i></a>
                            <svg class="stat-chart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 50">
                                <path d="M0,45 L10,40 L20,35 L30,25 L40,30 L50,20 L60,15 L70,10 L80,15 L90,5 L100,10" fill="none" stroke="#fff" stroke-width="2"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box card-green targeticas">
                        <div class="inner">
                            <h3>{{$total}}</h3>
                            <p>Habitantes registrados</p>
                        </div>
                        <div class="icon"><i class="ion ion-stats-bars"></i></div>
                        <div style="display:flex;">
                            <a href="{{ route('habitantes.index') }}" class="small-box-footer stat-info-btn">Mas informacion <i class="fas fa-arrow-circle-right"></i></a>
                            <svg class="stat-chart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 50">
                                <path d="M0,45 L10,40 L20,35 L30,25 L40,30 L50,20 L60,15 L70,10 L80,15 L90,5 L100,10" fill="none" stroke="#fff" stroke-width="2"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box card-yellow targeticas">
                        <div class="inner">
                            <h3>{{$totalf}}</h3>
                            <p>Familiares registrados</p>
                        </div>
                        <div style="display:flex;">
                            <a href="{{ route('familiares.index') }}" class="small-box-footer stat-info-btn">Mas informacion <i class="fas fa-arrow-circle-right"></i></a>
                            <svg class="stat-chart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 50">
                                <path d="M0,45 L10,40 L20,35 L30,25 L40,30 L50,20 L60,15 L70,10 L80,15 L90,5 L100,10" fill="none" stroke="#fff" stroke-width="2"/>
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box card-red targeticas" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%) !important;">
                        <div class="inner">
                            <h3>{{ $totalEncuestas }} <span style="font-size: 1.1rem; font-weight: normal;">({{ $coberturaEncuestas }}%)</span></h3>
                            <p>Caracterizaciones con IA</p>
                        </div>
                        <div class="icon"><i class="fas fa-robot"></i></div>
                        <div style="display:flex;">
                            <a href="{{ route('encuestas.index') }}" class="small-box-footer stat-info-btn">Ver Observatorio IA <i class="fas fa-arrow-circle-right"></i></a>
                            <svg class="stat-chart" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 50">
                                <path d="M0,45 L10,40 L20,35 L30,25 L40,30 L50,20 L60,15 L70,10 L80,15 L90,5 L100,10" fill="none" stroke="#fff" stroke-width="2"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Banner de Éxito e Impacto Institucional (100% Culminados) ── --}}
            <div class="card mb-4 shadow-sm border-0" style="border-radius: 12px; background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #3b82f6 100%); color: white;">
                <div class="card-body p-3 p-md-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center mr-3 shadow"
                                     style="width: 55px; height: 55px; min-width: 55px; font-size: 1.6rem;">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <div>
                                    <h4 class="font-weight-bold mb-1">
                                        Impacto Social: {{ $totalEgresados }} Habitantes con Proceso Culminado al 100%
                                    </h4>
                                    <p class="mb-0 text-white-50 small">
                                        Beneficiarios que completaron todas sus fases multidimensionales (Médica, Psiquiátrica, Psicológica, Familiar y Laboral) con certificación formal de egreso.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-md-right mt-3 mt-md-0">
                            <div class="d-inline-block text-center bg-white text-dark py-2 px-3 rounded shadow-sm">
                                <span class="d-block text-muted small font-weight-bold">Tasa de Reinserción</span>
                                <span class="h4 font-weight-bold text-success mb-0">{{ $tasaExito }}%</span>
                            </div>
                            <a href="{{ route('habitantes.index') }}" class="btn btn-warning btn-sm font-weight-bold ml-2 shadow-sm text-dark">
                                <i class="fas fa-users mr-1"></i> Ver Casos
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════════════════ --}}
            {{-- ── OBSERVATORIO DE SALUD PÚBLICA Y RUTAS DE ATENCIÓN IA ── --}}
            {{-- ═══════════════════════════════════════════════════════════ --}}
            <div class="row mb-4">
                {{-- Distribución de Rutas --}}
                <div class="col-lg-7 mb-3 mb-lg-0">
                    <div class="card h-100 shadow-sm" style="border-radius:12px; border:none; overflow:hidden;">
                        <div class="card-header bg-white border-0 pt-3 pb-1 d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="card-title font-weight-bold text-dark mb-0">
                                    <i class="fas fa-brain text-warning mr-2"></i>Observatorio de Rutas de Inserción Social
                                </h3>
                                <p class="text-muted small mb-0 mt-1">1.ª Fase Prioritaria sugerida por el modelo de IA para los habitantes evaluados</p>
                            </div>
                            <a href="{{ route('encuestas.index') }}" class="btn btn-outline-primary btn-xs font-weight-bold">Ver Detalles</a>
                        </div>
                        <div class="card-body pt-2 pb-3">
                            @php
                                $totalRutasSuma = array_sum($rutasDistribucion) ?: 1;
                            @endphp

                            {{-- Médica --}}
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                    <span class="text-danger"><i class="fas fa-heartbeat mr-1"></i> Atención Médica y Salud Física</span>
                                    <span>{{ $rutasDistribucion['medica'] }} casos ({{ round(($rutasDistribucion['medica'] / $totalRutasSuma) * 100) }}%)</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 4px;">
                                    <div class="progress-bar bg-danger" style="width: {{ round(($rutasDistribucion['medica'] / $totalRutasSuma) * 100) }}%"></div>
                                </div>
                            </div>

                            {{-- Psiquiátrica --}}
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                    <span class="text-warning" style="color: #b37400 !important;"><i class="fas fa-brain mr-1"></i> Atención Psiquiátrica y Adicciones</span>
                                    <span>{{ $rutasDistribucion['psiquiatrica'] }} casos ({{ round(($rutasDistribucion['psiquiatrica'] / $totalRutasSuma) * 100) }}%)</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 4px;">
                                    <div class="progress-bar bg-warning" style="width: {{ round(($rutasDistribucion['psiquiatrica'] / $totalRutasSuma) * 100) }}%"></div>
                                </div>
                            </div>

                            {{-- Psicológica --}}
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                    <span class="text-info"><i class="fas fa-comments mr-1"></i> Atención Psicológica y Emocional</span>
                                    <span>{{ $rutasDistribucion['psicologica'] }} casos ({{ round(($rutasDistribucion['psicologica'] / $totalRutasSuma) * 100) }}%)</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 4px;">
                                    <div class="progress-bar bg-info" style="width: {{ round(($rutasDistribucion['psicologica'] / $totalRutasSuma) * 100) }}%"></div>
                                </div>
                            </div>

                            {{-- Familiar --}}
                            <div class="mb-3">
                                <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                    <span class="text-primary"><i class="fas fa-users mr-1"></i> Revinculación y Apoyo Familiar</span>
                                    <span>{{ $rutasDistribucion['familiar'] }} casos ({{ round(($rutasDistribucion['familiar'] / $totalRutasSuma) * 100) }}%)</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 4px;">
                                    <div class="progress-bar bg-primary" style="width: {{ round(($rutasDistribucion['familiar'] / $totalRutasSuma) * 100) }}%"></div>
                                </div>
                            </div>

                            {{-- Laboral --}}
                            <div class="mb-1">
                                <div class="d-flex justify-content-between small font-weight-bold mb-1">
                                    <span class="text-success"><i class="fas fa-briefcase mr-1"></i> Capacitación e Inserción Laboral</span>
                                    <span>{{ $rutasDistribucion['laboral'] }} casos ({{ round(($rutasDistribucion['laboral'] / $totalRutasSuma) * 100) }}%)</span>
                                </div>
                                <div class="progress" style="height: 8px; border-radius: 4px;">
                                    <div class="progress-bar bg-success" style="width: {{ round(($rutasDistribucion['laboral'] / $totalRutasSuma) * 100) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Radar de Alertas Epidemiológicas --}}
                <div class="col-lg-5">
                    <div class="card h-100 shadow-sm" style="border-radius:12px; border:none; overflow:hidden;">
                        <div class="card-header bg-white border-0 pt-3 pb-1">
                            <h3 class="card-title font-weight-bold text-dark mb-0">
                                <i class="fas fa-radiation-alt text-danger mr-2"></i>Radar de Alertas Epidemiológicas y Clínicas
                            </h3>
                            <p class="text-muted small mb-0 mt-1">Casos detectados en calle con necesidad de intervención prioritaria</p>
                        </div>
                        <div class="card-body pt-2 pb-3">
                            <ul class="list-group list-group-flush small">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <span><i class="fas fa-lungs text-danger mr-2"></i> Sospecha de Tuberculosis (Tos > 15 días)</span>
                                    <span class="badge badge-pill badge-danger font-weight-bold">{{ $alertasCriticas['tbc'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <span><i class="fas fa-band-aid text-warning mr-2"></i> Heridas abiertas / Infecciones activas</span>
                                    <span class="badge badge-pill badge-warning font-weight-bold" style="color:#b37400;">{{ $alertasCriticas['heridas'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <span><i class="fas fa-head-side-virus text-purple mr-2"></i> Episodio psicótico activo / Alucinaciones</span>
                                    <span class="badge badge-pill badge-danger font-weight-bold">{{ $alertasCriticas['psicosis'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <span><i class="fas fa-exclamation-triangle text-danger mr-2"></i> Riesgo suicida / Agresividad severa</span>
                                    <span class="badge badge-pill badge-danger font-weight-bold">{{ $alertasCriticas['suicida_agresivo'] }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2">
                                    <span><i class="fas fa-tint-slash text-info mr-2"></i> Síndrome de abstinencia severo</span>
                                    <span class="badge badge-pill badge-info font-weight-bold">{{ $alertasCriticas['abstinencia'] }}</span>
                                </li>
                            </ul>
                            <div class="mt-3 text-center">
                                <a href="{{ route('encuestas.index', ['alerta' => 'critica']) }}" class="btn btn-outline-danger btn-sm btn-block font-weight-bold">
                                    <i class="fas fa-filter mr-1"></i> Filtrar Habitantes en Alerta Crítica
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="vamosave">

                {{-- ── Mapas de calor (lado a lado en PC, apilados en móvil) ── --}}
                <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"/>
                <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"></script>

                <div class="row mapas-row">
                    {{-- Mapa Comunas --}}
                    <section class="col-lg-6 connectedSortable">
                        <div class="card" style="border-radius:12px; overflow:hidden; height:100%;">
                            <div style="padding:16px 20px 0;">
                                <h2 style="margin:0 0 4px; font-size:18px; font-weight:600;">Mapa de calor — Habitantes de calle por comuna</h2>
                                <p style="margin:0 0 12px; color:#666; font-size:13px;">Ocaña, Norte de Santander · Las zonas más oscuras concentran más habitantes</p>
                            </div>
                            <div id="map"></div>
                        </div>
                    </section>

                    {{-- Mapa Barrios --}}
                    <section class="col-lg-6 connectedSortable">
                        <div class="card" style="border-radius:12px; overflow:hidden; height:100%;">
                            <div style="padding:16px 20px 0;">
                                <h2 style="margin:0 0 4px; font-size:18px; font-weight:600;">Mapa de calor — Habitantes de calle por barrio</h2>
                                <p style="margin:0 0 12px; color:#666; font-size:13px;">Ocaña, Norte de Santander · Zoom en cada barrio para ver el detalle</p>
                            </div>
                            <div id="mapBarrios"></div>
                        </div>
                    </section>
                </div>

                {{-- ── Mapa tiempo real ── --}}
                <div class="row" style="margin-top:20px;">
                    <section class="col-lg-12 connectedSortable">
                        <div class="card home-map-card" style="width:100%;">
                            <div class="home-map-header">
                                <h2>Ubicación del dispositivo en tiempo real</h2>
                                <p>Abre este panel desde un celular con GPS activo para que aparezca el punto en el mapa y se comparta en vivo.</p>
                            </div>
                            <div class="home-location-panel">
                                <div id="homeLocationStatus" class="home-location-status">⏳ Esperando ubicación del dispositivo...</div>
                                <div class="home-location-actions">
                                    <button type="button" id="homeLocationRetry" class="home-location-btn">Actualizar ubicación</button>
                                </div>
                            </div>
                            <div class="home-active-devices-panel">
                                <div class="home-active-devices-header">
                                    <div>
                                        <h3>Dispositivos activos</h3>
                                        <p>Listado en vivo de los equipos que reportaron ubicación en los últimos 2 minutos.</p>
                                    </div>
                                    <div id="homeActiveDeviceCount" class="home-active-device-count">0 activos</div>
                                </div>
                                <div id="homeActiveDeviceList" class="home-active-device-list"></div>
                            </div>
                            <div id="mapUbicacion"></div>
                        </div>
                    </section>
                </div>

            </div>

            {{-- ── Scripts de mapas ── --}}
            <script>
                // Mapa de comunas
                (function() {
                    var contadores = {
                        comuna_1: @json($contador1), comuna_2: @json($contador2),
                        comuna_3: @json($contador3), comuna_4: @json($contador4),
                        comuna_5: @json($contador5), comuna_6: @json($contador6)
                    };
                    var nombresComunas = { comuna_1:'Comuna 1', comuna_2:'Comuna 2', comuna_3:'Comuna 3', comuna_4:'Comuna 4', comuna_5:'Comuna 5', comuna_6:'Comuna 6' };
                    var valores = Object.values(contadores);
                    var maxVal = Math.max.apply(null, valores) || 1;
                    function colorPorConteo(n) {
                        var r = n / maxVal;
                        if (r === 0)    return { fill:'#d4edda', border:'#82c091', label:'Sin registros', badge:'#28a745' };
                        if (r <= 0.25)  return { fill:'#a8d5a2', border:'#5aaa72', label:'Bajo',          badge:'#28a745' };
                        if (r <= 0.50)  return { fill:'#f9e07a', border:'#d4a017', label:'Moderado',      badge:'#d4a017' };
                        if (r <= 0.75)  return { fill:'#f4a44a', border:'#c96b10', label:'Alto',          badge:'#c96b10' };
                        return             { fill:'#e03c31', border:'#9b1c1c', label:'Crítico',         badge:'#9b1c1c' };
                    }
                    var comunaCoords = {
                        comuna_1:[[8.232320106113454,-73.35460709651709],[8.232982257565421,-73.35414032016514],[8.233859991504438,-73.35382913593052],[8.233290234607704,-73.35213318185187],[8.233475020718092,-73.35062393831397],[8.235630852348624,-73.35110627385254],[8.23804844955166,-73.35163528704204],[8.239649907112726,-73.35238212920218],[8.241389944940906,-73.35241324762565],[8.244408045541787,-73.35457597806062],[8.247225945251795,-73.35575847818707],[8.249150728531895,-73.35580515582227],[8.24942789655214,-73.35736107699533],[8.248355490221545,-73.35804775138052],[8.244968381059085,-73.35784390349913],[8.243205798649925,-73.35898116005565],[8.239993033755805,-73.35840373194316],[8.237497736044343,-73.35812475615168],[8.236308502246661,-73.3600130312385],[8.235023700954239,-73.35798528122798],[8.235455995119151,-73.35634274137607],[8.235310694325927,-73.35583556314562],[8.234399260861117,-73.35619592662515],[8.233765218952437,-73.35626266060284],[8.233466954565996,-73.35552885559284],[8.232536933940416,-73.35527402025768]],
                        comuna_2:[[8.233554180473925,-73.35044025583477],[8.23373796107143,-73.34974390078607],[8.234381192490966,-73.34937251142676],[8.234794697851681,-73.34904754573736],[8.235277120226657,-73.34644782022217],[8.23741355510592,-73.34531044030928],[8.239733756266132,-73.34312852782331],[8.240491838844916,-73.34373203553218],[8.24017022823132,-73.34586752434824],[8.240285089194753,-73.3470281160961],[8.242306636648951,-73.3466335149116],[8.242076915872143,-73.3489779101454],[8.246717249743696,-73.35136872904717],[8.24910794090624,-73.34887027729268],[8.251963508967929,-73.34954130801817],[8.252461571050967,-73.34840055578485],[8.250834565921767,-73.34746111276918],[8.24910794090624,-73.34578353595546],[8.248842305618886,-73.34366978917022],[8.250004458682865,-73.34283100076337],[8.249838437025838,-73.34152249084867],[8.250569692638573,-73.34188460748193],[8.25236344962489,-73.34514328831123],[8.2553279650472,-73.34869547340783],[8.258527271644889,-73.35134532410643],[8.257216083551523,-73.35192829126012],[8.257006293052454,-73.35282924049766],[8.25753076909107,-73.35415416584695],[8.259915552232751,-73.35398695832696],[8.259252478029953,-73.35644929691833],[8.25332876523717,-73.35492172912747],[8.252123553155117,-73.35861013569873],[8.249589213227221,-73.35655550296086],[8.246023428242383,-73.35610884350537],[8.243754275611481,-73.35473908833646],[8.241750337843577,-73.35366710603844],[8.240895714236782,-73.35220801902172],[8.239127521602857,-73.3520889098775],[8.238155012188473,-73.35143380955131],[8.237771901801446,-73.35223779627482],[8.236386807308063,-73.35185069155611],[8.235738463539384,-73.35113603669076],[8.234382832228157,-73.35170180512581],[8.23352819271158,-73.35065960011387]],
                        comuna_3:[[8.233396087498702,-73.35058470061843],[8.233748058316724,-73.34977181709509],[8.23520621980102,-73.3473839717453],[8.235155938459934,-73.34580900991882],[8.23676493820703,-73.34555498381779],[8.23802196470845,-73.34458968463382],[8.238675616911301,-73.34387841155092],[8.239580672025024,-73.34418324287215],[8.239882356602887,-73.34316713846799],[8.23746887353971,-73.34047446179693],[8.234406039029937,-73.34139925623555],[8.232757804496176,-73.34043200753844],[8.228714979816104,-73.33681129997],[8.228714979816104,-73.33472243021896],[8.227107026714162,-73.33319059240154],[8.226693552004729,-73.33323701172932],[8.227061085101075,-73.33421181761315],[8.225919939766767,-73.33467209281562],[8.224516773000476,-73.3347346406381],[8.22379455287573,-73.33677786950562],[8.22272956386839,-73.3377638341701],[8.223821041508941,-73.33892044665636],[8.22491251614444,-73.34039983472016],[8.22533845665035,-73.34201371260794],[8.2251254864546,-73.34365448846052],[8.22549818422206,-73.3444614274044],[8.22648316949187,-73.34481110094676],[8.226864597282624,-73.34606559145789],[8.226293308073496,-73.34732694352185],[8.224389004762447,-73.34880208407122],[8.22430436884738,-73.34925103989059],[8.225637382410428,-73.34860967443434],[8.227012709165377,-73.34871656867705],[8.227097344502093,-73.3508972112283],[8.226102878161239,-73.35194477493798],[8.224981455668972,-73.35183788069526],[8.224346686814302,-73.35247924615152],[8.225362316493857,-73.35260751924275],[8.2266530087898,-73.35316336930484],[8.22591244815036,-73.35451023676296],[8.225214204003146,-73.35457437344911],[8.225573905691697,-73.35666950060619],[8.226807971771823,-73.35757125355994],[8.225045913566062,-73.36045376614368],[8.225381544304456,-73.36325149894553],[8.226262573640518,-73.3638873473096],[8.227374345959868,-73.36346344840021],[8.228024626436753,-73.36234011629038],[8.22825537086557,-73.36032659647087],[8.229258914930117,-73.35941212006367],[8.230509648098472,-73.36049391640988],[8.231677406257376,-73.36047265671976],[8.233160769764712,-73.35815535049817],[8.233907709578657,-73.35680536016936],[8.2336131419367,-73.3560719008607],[8.23286620157654,-73.35638016636723],[8.232077178539868,-73.3545199433757],[8.232876721873826,-73.35414789879886],[8.232119259806641,-73.3518305925463],[8.233297533504887,-73.35064004990035]],
                        comuna_4:[[8.23386227742074,-73.3568842445085],[8.233119185231143,-73.35811009141365],[8.23195146611585,-73.35948916918196],[8.231769483605953,-73.36053113905133],[8.232771053608134,-73.3615677163265],[8.232398906321766,-73.3629777996042],[8.23253846159513,-73.36314230931993],[8.233189718887262,-73.36243726768107],[8.234771339280488,-73.36304830376812],[8.235981766594103,-73.36281227152173],[8.237394007711774,-73.36330583235065],[8.2375532798658,-73.36304834029336],[8.239103537425155,-73.36341308632196],[8.239666296377163,-73.36405681645161],[8.241513834241262,-73.36355255062864],[8.241789903059646,-73.36333797391423],[8.243987828764562,-73.36375639845782],[8.244380693413692,-73.36337016037189],[8.244943444798702,-73.36260841303573],[8.246153888516208,-73.36361692356665],[8.245962766079248,-73.36488292618165],[8.246780344745154,-73.36441085740996],[8.248245611415166,-73.36443231506715],[8.24927554195133,-73.36333797382366],[8.249997896418304,-73.3602741363807],[8.250901261774963,-73.35851039655037],[8.250181631899729,-73.35787606895362],[8.248466763966167,-73.35821643979806],[8.246323168586114,-73.35796889736574],[8.246386899230266,-73.3585160765292],[8.244794210371259,-73.3587842974222],[8.24445315202266,-73.3600790253041],[8.243040929182518,-73.35849838424703],[8.24153262956978,-73.35805852461304],[8.240056614927312,-73.35888406972475],[8.239058491536126,-73.35822964689407],[8.238920456198052,-73.35918451327319],[8.238124097538053,-73.35826183340124],[8.237157846878816,-73.3580257990154],[8.235989848367824,-73.35859442730484],[8.23581995739686,-73.35791851065444],[8.235618246186558,-73.35640574007093],[8.234057368683393,-73.35677052048543]],
                        comuna_5:[[8.249366564666717,-73.35718845609732],[8.252184617553041,-73.35877041517075],[8.25293609492802,-73.35617600229033],[8.25287347186804,-73.35551157947948],[8.253374456069904,-73.35497371339453],[8.25715936890186,-73.35570478226859],[8.257515126175726,-73.35424792589818],[8.259947253734872,-73.35395446170071],[8.261564291801372,-73.35299717367063],[8.261953829761088,-73.35239644583102],[8.26177549626461,-73.3516756309861],[8.261374245602822,-73.35034662861575],[8.262377371492228,-73.3489275243898],[8.264651114065888,-73.35090976521336],[8.26367028554332,-73.35304968428424],[8.262176746518369,-73.35235139490321],[8.261730912877885,-73.35300463335643],[8.260482576004806,-73.35343261717061],[8.260103615815583,-73.35395070284041],[8.26099528626983,-73.35435616119068],[8.260794660593287,-73.35606809644739],[8.265230693484797,-73.35685648780007],[8.2680171207491,-73.351472901927],[8.270067918724267,-73.35304968437181],[8.270001045048396,-73.35534728169003],[8.267838790082042,-73.35597799467935],[8.267281505952251,-73.35672133498818],[8.265899437911873,-73.35726194612188],[8.265495931146676,-73.35931111352981],[8.262948181485324,-73.36028118317445],[8.259461748623389,-73.36544532265727],[8.261144243104937,-73.36459525647268],[8.26343429351119,-73.3638396420864],[8.259975844920392,-73.37465437299008],[8.255613886911643,-73.3746528398946],[8.253484850959268,-73.37247209616066],[8.253484850959268,-73.37033952769144],[8.253364252040692,-73.3675976539453],[8.251021295544762,-73.36543793568772],[8.251039498425941,-73.36467398480706],[8.25010915401151,-73.36458126878702],[8.250212524984487,-73.36266631643278],[8.249075442794421,-73.36284040301044],[8.250591551654084,-73.35827933467584],[8.249487339948297,-73.35732443952824]],
                        comuna_6:[[8.263600667330987,-73.3607382170331],[8.264012839306035,-73.359648563548],[8.265231490891344,-73.35920876340302],[8.266058430894175,-73.35850508317101],[8.266754800078017,-73.35813125304777],[8.26736412210515,-73.35927473342475],[8.26886566173052,-73.35995642366274],[8.270258388952472,-73.3609679639962],[8.270998273353493,-73.36008836369368],[8.271520543812754,-73.36026428375166],[8.271738156299833,-73.36101194399815],[8.274632391009558,-73.36244129450354],[8.277417799768537,-73.36400258501827],[8.277918300817174,-73.36551989551849],[8.279394059768858,-73.36547699056418],[8.27970195311473,-73.364908362271],[8.279893097860354,-73.36491913474279],[8.280062969865657,-73.36498350775712],[8.279818778834994,-73.36765498785151],[8.279297257436616,-73.36771826672374],[8.278033625169844,-73.36829444634732],[8.276552645861765,-73.3679690001401],[8.276326088753514,-73.36814510899875],[8.275972016111018,-73.36807329070957],[8.275994781655147,-73.36828033673774],[8.276393178464428,-73.36838385975183],[8.276654981862542,-73.36834935208046],[8.276871254103662,-73.36822282395214],[8.277019229779148,-73.36830334185198],[8.277019229779148,-73.36845287509455],[8.276324881897168,-73.36867142367983],[8.275334297645854,-73.36955838204896],[8.273840251863582,-73.36897675211029],[8.272885039252474,-73.370969144031],[8.273277827663964,-73.37156992070749],[8.271833888410756,-73.37208490482207],[8.271515371686776,-73.37236385455081],[8.269795397017418,-73.37205276967123],[8.269954656106552,-73.37043271547743],[8.268726421708251,-73.37047277255314],[8.266496686444036,-73.37002807155632],[8.265880573161006,-73.37115464741494],[8.26400288864804,-73.3712435876143],[8.26356280504739,-73.37228122327355],[8.265890382827951,-73.374595083834],[8.265745575252094,-73.37639979169927],[8.265359421456575,-73.37693632647003],[8.264804324713154,-73.37671683497291],[8.26451470871083,-73.37496090299587],[8.262270177483515,-73.37439998028097],[8.261932289956388,-73.37118077165641],[8.260363522647593,-73.37013209005902],[8.258906701163784,-73.37126569488724],[8.257834337939691,-73.3707954535113],[8.259129266750895,-73.36922116716579],[8.260010548435979,-73.36838435672112],[8.260053018586246,-73.36751532102777],[8.26042463220615,-73.36657118348435],[8.26114855802363,-73.36610870721174],[8.262044030568322,-73.36574979557305],[8.26292329487967,-73.36388397349322],[8.263362926300529,-73.36375070048751],[8.262778282653947,-73.36246913340766],[8.263534138155865,-73.36075061762637]]
                    };
                    var map = L.map('map').setView([8.2371,-73.3562],13);
                    window.homeComunasMap = map;
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap contributors',opacity:0.6}).addTo(map);
                    Object.keys(comunaCoords).forEach(function(id){
                        var n=contadores[id]||0, color=colorPorConteo(n), nombre=nombresComunas[id];
                        var poly=L.polygon(comunaCoords[id],{color:color.border,weight:2,fillColor:color.fill,fillOpacity:0.75}).addTo(map);
                        poly.bindTooltip('<b>'+nombre+'</b><br>'+n+' habitante'+(n!==1?'s':'')+'<br><span style="background:'+color.badge+';color:#fff;padding:2px 7px;border-radius:12px;font-size:11px;">'+color.label+'</span>',{permanent:false,sticky:true,direction:'top'});
                        poly.on('mouseover',function(){this.setStyle({weight:3,fillOpacity:0.9});});
                        poly.on('mouseout', function(){this.setStyle({weight:2,fillOpacity:0.75});});
                    });
                    var leyenda=L.control({position:'bottomright'});
                    leyenda.onAdd=function(){
                        var div=L.DomUtil.create('div','leyenda-calor');
                        div.innerHTML='<strong>Nivel de concentración</strong><div class="leyenda-item"><div class="leyenda-color" style="background:#d4edda"></div> Sin registros</div><div class="leyenda-item"><div class="leyenda-color" style="background:#a8d5a2"></div> Bajo</div><div class="leyenda-item"><div class="leyenda-color" style="background:#f9e07a"></div> Moderado</div><div class="leyenda-item"><div class="leyenda-color" style="background:#f4a44a"></div> Alto</div><div class="leyenda-item"><div class="leyenda-color" style="background:#e03c31"></div> Crítico</div>';
                        return div;
                    };
                    leyenda.addTo(map);
                })();

                // Mapa de barrios
                (function(){
                    var contadoresBarrios=@json($contadoresBarrios);
                    var maxVal=Math.max.apply(null,Object.values(contadoresBarrios).concat([1]));
                    function colorPorConteo(n){var r=n/maxVal;if(r===0)return{fill:'#d4edda',border:'#82c091',label:'Sin registros',badge:'#28a745'};if(r<=0.25)return{fill:'#a8d5a2',border:'#5aaa72',label:'Bajo',badge:'#28a745'};if(r<=0.50)return{fill:'#f9e07a',border:'#d4a017',label:'Moderado',badge:'#d4a017'};if(r<=0.75)return{fill:'#f4a44a',border:'#c96b10',label:'Alto',badge:'#c96b10'};return{fill:'#e03c31',border:'#9b1c1c',label:'Crítico',badge:'#9b1c1c'};}
                    var mapB=L.map('mapBarrios').setView([8.2371,-73.3562],14);
                    window.homeBarriosMap=mapB;
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap contributors',opacity:0.6}).addTo(mapB);
                    var barrios=@json($barrios);
                    barrios.forEach(function(barrio){
                        fetch('/'+barrio.geojson_path).then(function(r){return r.json();}).then(function(geojson){
                            var n=contadoresBarrios[barrio.nombre]||0,color=colorPorConteo(n);
                            L.geoJSON(geojson,{style:{color:color.border,weight:1.5,fillColor:color.fill,fillOpacity:0.75},onEachFeature:function(feature,layer){
                                layer.bindTooltip('<b>'+barrio.nombre+'</b><br>'+n+' habitante'+(n!==1?'s':'')+'<br><span style="background:'+color.badge+';color:#fff;padding:2px 7px;border-radius:12px;font-size:11px;">'+color.label+'</span>',{sticky:true,direction:'top'});
                                layer.on('mouseover',function(){this.setStyle({weight:3,fillOpacity:0.9});});
                                layer.on('mouseout',function(){this.setStyle({weight:1.5,fillOpacity:0.75});});
                            }}).addTo(mapB);
                        }).catch(function(){});
                    });
                    var leyendaB=L.control({position:'bottomright'});
                    leyendaB.onAdd=function(){var div=L.DomUtil.create('div','leyenda-calor');div.innerHTML='<strong>Nivel de concentración</strong><div class="leyenda-item"><div class="leyenda-color" style="background:#d4edda"></div> Sin registros</div><div class="leyenda-item"><div class="leyenda-color" style="background:#a8d5a2"></div> Bajo</div><div class="leyenda-item"><div class="leyenda-color" style="background:#f9e07a"></div> Moderado</div><div class="leyenda-item"><div class="leyenda-color" style="background:#f4a44a"></div> Alto</div><div class="leyenda-item"><div class="leyenda-color" style="background:#e03c31"></div> Crítico</div>';return div;};
                    leyendaB.addTo(mapB);
                })();

                // Mapa tiempo real
                (function(){
                    var statusEl=document.getElementById('homeLocationStatus');
                    var retryBtn=document.getElementById('homeLocationRetry');
                    var mapDevice=L.map('mapUbicacion').setView([8.2371,-73.3562],14);
                    window.homeLocationMap=mapDevice;
                    var initialActiveLocations=@json($activeLocations??[]);
                    window.homeInitialActiveLocations=initialActiveLocations;
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap contributors',maxZoom:19,opacity:0.85}).addTo(mapDevice);
                    function setStatus(message,tone){statusEl.textContent=message;statusEl.style.background=tone==='error'?'#fee2e2':tone==='ok'?'#dcfce7':'#eef6ff';statusEl.style.color=tone==='error'?'#991b1b':tone==='ok'?'#14532d':'#0f4c81';statusEl.style.borderLeftColor=tone==='error'?'#ef4444':tone==='ok'?'#10b981':'#3b82f6';}
                    function updateActiveStatus(locations){var count=Array.isArray(locations)?locations.length:0;if(count>0){setStatus('📡 '+count+' dispositivos activos en vivo','ok');}else{setStatus('📡 Mapa en vivo listo. Esperando dispositivos activos...','info');}}
                    window.homeUpdateActiveStatus=updateActiveStatus;
                    updateActiveStatus(Array.isArray(initialActiveLocations)?initialActiveLocations:[]);
                    retryBtn.addEventListener('click',function(){mapDevice.invalidateSize();mapDevice.setView([8.2371,-73.3562],mapDevice.getZoom()||14);setStatus('📡 Vista actualizada.','ok');});
                })();
            </script>

            <script>
                (function(){
                    var activeMarkersComunas={}, activeMarkersBarrios={}, activeMarkersUbicacion={};
                    var activeDeviceListEl=document.getElementById('homeActiveDeviceList');
                    var activeDeviceCountEl=document.getElementById('homeActiveDeviceCount');
                    var currentActiveLocations=Array.isArray(window.homeInitialActiveLocations)?window.homeInitialActiveLocations.slice():[];
                    var markerColor='#1d4ed8', circleFill='#60a5fa';

                    function buildVisibleLocations(locations){
                        var prep=Array.isArray(locations)?locations.map(function(l){return Object.assign({},l);}):[];
                        var groups={};
                        prep.forEach(function(l){var lat=Number(l.latitude),lng=Number(l.longitude);if(isNaN(lat)||isNaN(lng)){l.display_latitude=lat;l.display_longitude=lng;return;}var k=lat.toFixed(5)+'|'+lng.toFixed(5);if(!groups[k])groups[k]=[];groups[k].push(l);});
                        Object.keys(groups).forEach(function(k){var g=groups[k];if(g.length===1){g[0].display_latitude=Number(g[0].latitude);g[0].display_longitude=Number(g[0].longitude);return;}var sr=0.00008*Math.min(g.length,4);g.forEach(function(l,i){var a=(Math.PI*2*i)/g.length;l.display_latitude=Number(l.latitude)+(Math.cos(a)*sr);l.display_longitude=Number(l.longitude)+(Math.sin(a)*sr);});});
                        return prep;
                    }
                    function escapeHtml(v){return String(v).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#39;');}
                    function formatTime(l){var t=l.updated_at||l.created_at,d=new Date(t);if(isNaN(d.getTime()))return'Sin hora';return d.toLocaleString('es-ES',{day:'2-digit',month:'2-digit',year:'numeric',hour:'2-digit',minute:'2-digit',second:'2-digit'});}

                    window.homeFocusDevice=function(trackerKey){
                        var key=String(trackerKey);
                        var location=currentActiveLocations.find(function(i){return String(i.tracker_key||i.user_id||i.id)===key;});
                        if(!location)return;
                        var lat=Number(location.display_latitude||location.latitude),lng=Number(location.display_longitude||location.longitude);
                        if(isNaN(lat)||isNaN(lng))return;
                        [window.homeComunasMap,window.homeBarriosMap,window.homeLocationMap].forEach(function(m){if(m)m.setView([lat,lng],16);});
                        [activeMarkersComunas,activeMarkersBarrios,activeMarkersUbicacion].forEach(function(ms){if(ms[key]&&ms[key].marker)ms[key].marker.openPopup();});
                    };

                    function renderActiveDeviceList(locations){
                        currentActiveLocations=Array.isArray(locations)?locations.slice():[];
                        if(activeDeviceCountEl)activeDeviceCountEl.textContent=currentActiveLocations.length+' activo'+(currentActiveLocations.length===1?'':'s');
                        if(!activeDeviceListEl)return;
                        if(!currentActiveLocations.length){activeDeviceListEl.innerHTML='<div class="home-active-device-empty">No hay dispositivos activos en los últimos 2 minutos.</div>';return;}
                        activeDeviceListEl.innerHTML=currentActiveLocations.map(function(l){
                            var tk=String(l.tracker_key||l.user_id||l.id),dn=l.user_name||l.device_name||'Dispositivo',dev=l.device_name&&l.device_name!==dn?l.device_name:'',lat=Number(l.latitude),lng=Number(l.longitude),acc=Math.round(Number(l.accuracy)||0),meta=[];
                            if(!isNaN(lat)&&!isNaN(lng))meta.push('📍 '+lat.toFixed(6)+', '+lng.toFixed(6));
                            if(acc>0)meta.push('±'+acc+' m');
                            if(dev)meta.push('📱 '+escapeHtml(dev));
                            meta.push('⏰ '+escapeHtml(formatTime(l)));
                            return '<button type="button" class="home-active-device-item" onclick="window.homeFocusDevice('+JSON.stringify(tk)+')">'+'<div class="home-active-device-top"><div><p class="home-active-device-name">'+escapeHtml(dn)+'</p></div><span class="home-active-device-badge">Activo</span></div>'+'<div class="home-active-device-meta">'+meta.join('<br>')+'</div></button>';
                        }).join('');
                    }

                    function updateMarkerOnMap(targetMap,markersObj,key,loc){
                        if(!targetMap)return;
                        var latlng=[Number(loc.display_latitude||loc.latitude),Number(loc.display_longitude||loc.longitude)],acc=Math.max(0,Number(loc.accuracy)||0);
                        if(isNaN(latlng[0])||isNaN(latlng[1]))return;
                        var slot=markersObj[key];
                        if(!slot){
                            var marker=L.marker(latlng,{icon:L.divIcon({className:'axis-device-marker-icon',html:'<span class="axis-device-marker"><span class="axis-device-marker__pulse"></span><span class="axis-device-marker__dot"></span></span>',iconSize:[34,34],iconAnchor:[17,17]}),zIndexOffset:1000,riseOnHover:true}).addTo(targetMap);
                            var circle=L.circle(latlng,{radius:acc,color:markerColor,weight:1,fillColor:circleFill,fillOpacity:0.18}).addTo(targetMap);
                            marker.bindPopup('📱 '+(loc.user_name||loc.device_name||'Dispositivo')+'<br>±'+Math.round(acc)+' m');
                            markersObj[key]={marker:marker,circle:circle};
                        }else{slot.marker.setLatLng(latlng);slot.circle.setLatLng(latlng);slot.circle.setRadius(acc);}
                    }

                    function fitMapsToLocations(locations){
                        if(!Array.isArray(locations)||locations.length===0)return;
                        var latLngs=locations.map(function(l){return[Number(l.display_latitude||l.latitude),Number(l.display_longitude||l.longitude)];}).filter(function(ll){return!isNaN(ll[0])&&!isNaN(ll[1]);});
                        if(!latLngs.length)return;
                        var bounds=L.latLngBounds(latLngs);
                        if(!bounds.isValid())return;
                        [window.homeComunasMap,window.homeBarriosMap,window.homeLocationMap].forEach(function(m){if(m){if(latLngs.length===1)m.setView(latLngs[0],16);else m.fitBounds(bounds.pad(0.2),{maxZoom:16,animate:true});}});
                    }

                    function pruneMissingMarkers(targetMap,markersObj,locations){
                        if(!targetMap)return;
                        var keys=new Set(locations.map(function(l){return String(l.tracker_key||l.user_id||l.id);}));
                        Object.keys(markersObj).forEach(function(k){if(keys.has(k))return;var s=markersObj[k];if(s.marker&&s.marker._map)s.marker.remove();if(s.circle&&s.circle._map)s.circle.remove();delete markersObj[k];});
                    }

                    function renderActiveLocations(locations){
                        if(!Array.isArray(locations))return;
                        var vis=buildVisibleLocations(locations);
                        [window.homeComunasMap,window.homeBarriosMap,window.homeLocationMap].forEach(function(m){if(m)m.invalidateSize(false);});
                        pruneMissingMarkers(window.homeComunasMap,activeMarkersComunas,vis);
                        pruneMissingMarkers(window.homeBarriosMap,activeMarkersBarrios,vis);
                        pruneMissingMarkers(window.homeLocationMap,activeMarkersUbicacion,vis);
                        renderActiveDeviceList(locations);
                        if(typeof window.homeUpdateActiveStatus==='function')window.homeUpdateActiveStatus(vis);
                        vis.forEach(function(l){var k=String(l.tracker_key||l.user_id||l.id);updateMarkerOnMap(window.homeComunasMap,activeMarkersComunas,k,l);updateMarkerOnMap(window.homeBarriosMap,activeMarkersBarrios,k,l);updateMarkerOnMap(window.homeLocationMap,activeMarkersUbicacion,k,l);});
                        fitMapsToLocations(vis);
                        currentActiveLocations=vis;
                    }

                    function loadActiveLocations(){fetch('/api/locations/active',{headers:{'Accept':'application/json'}}).then(function(r){return r.json();}).then(function(d){if(d&&d.success)renderActiveLocations(d.data||[]);}).catch(function(e){console.warn('Error cargando ubicaciones:',e);});}

                    function startPolling(){renderActiveLocations(currentActiveLocations);loadActiveLocations();setInterval(loadActiveLocations,5000);}
                    if(document.readyState==='loading'){document.addEventListener('DOMContentLoaded',startPolling);}else{startPolling();}
                })();
            </script>

            {{-- ── Gráfica ── --}}
            <div class="row">
                <section class="col-lg connectedSortable">
                    <div class="card home-chart-card">
                        <div class="home-map-header">
                            <h2>Habitantes por comuna</h2>
                            <p>Resumen general en una gráfica compacta.</p>
                        </div>
                        <div class="home-chart-wrap">
                            <canvas id="graficoComunas"></canvas>
                        </div>
                        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                new Chart(document.getElementById('graficoComunas').getContext('2d'), {
                                    type: 'bar',
                                    data: {
                                        labels: ['Comuna 1','Comuna 2','Comuna 3','Comuna 4','Comuna 5','Comuna 6'],
                                        datasets: [{
                                            label: 'Número de Habitantes',
                                            data: [@json($contador1),@json($contador2),@json($contador3),@json($contador4),@json($contador5),@json($contador6)],
                                            backgroundColor: 'rgba(54,162,235,0.5)',
                                            borderColor: 'rgb(54,162,235)',
                                            borderWidth: 1
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                                    }
                                });
                            });
                        </script>
                    </div>
                </section>
            </div>

        </div>
    </section>
</div>
@endsection