@extends('layouts.app')

@section('title', 'Observatorio y Listado de Rutas IA')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <i class="fas fa-brain text-warning mr-2"></i>Rutas de Inserción Social (IA)
                    </h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('habitantes.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-users mr-1"></i> Ir a Habitantes de Calle
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('layouts.partial.msg')

    <section class="content">
        <div class="container-fluid">

            {{-- ══ TARJETAS DE FILTRO RÁPIDO ══ --}}
            <div class="row mb-3">
                <div class="col-md-2 col-6 mb-2">
                    <a href="{{ route('encuestas.index') }}" class="text-decoration-none">
                        <div class="card text-center shadow-sm {{ empty($rutaFiltro) && empty($alertaFiltro) ? 'border-primary bg-light' : '' }}">
                            <div class="card-body p-2">
                                <span class="text-muted small font-weight-bold">TODAS</span>
                                <h4 class="mb-0 font-weight-bold text-dark">{{ $totalesRutas['todas'] }}</h4>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-2 col-6 mb-2">
                    <a href="{{ route('encuestas.index', ['ruta' => 'medica']) }}" class="text-decoration-none">
                        <div class="card text-center shadow-sm {{ $rutaFiltro === 'medica' ? 'border-danger' : '' }}" style="background: #fff5f5;">
                            <div class="card-body p-2">
                                <span class="text-danger small font-weight-bold"><i class="fas fa-heartbeat mr-1"></i> MÉDICA</span>
                                <h4 class="mb-0 font-weight-bold text-danger">{{ $totalesRutas['medica'] }}</h4>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-2 col-6 mb-2">
                    <a href="{{ route('encuestas.index', ['ruta' => 'psiquiatrica']) }}" class="text-decoration-none">
                        <div class="card text-center shadow-sm {{ $rutaFiltro === 'psiquiatrica' ? 'border-warning' : '' }}" style="background: #fffdf5;">
                            <div class="card-body p-2">
                                <span class="text-warning small font-weight-bold" style="color: #b37400 !important;"><i class="fas fa-brain mr-1"></i> PSIQUIÁTRICA</span>
                                <h4 class="mb-0 font-weight-bold text-warning" style="color: #b37400 !important;">{{ $totalesRutas['psiquiatrica'] }}</h4>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-2 col-6 mb-2">
                    <a href="{{ route('encuestas.index', ['ruta' => 'psicologica']) }}" class="text-decoration-none">
                        <div class="card text-center shadow-sm {{ $rutaFiltro === 'psicologica' ? 'border-info' : '' }}" style="background: #f0f9ff;">
                            <div class="card-body p-2">
                                <span class="text-info small font-weight-bold"><i class="fas fa-comments mr-1"></i> PSICOLÓGICA</span>
                                <h4 class="mb-0 font-weight-bold text-info">{{ $totalesRutas['psicologica'] }}</h4>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-2 col-6 mb-2">
                    <a href="{{ route('encuestas.index', ['ruta' => 'familiar']) }}" class="text-decoration-none">
                        <div class="card text-center shadow-sm {{ $rutaFiltro === 'familiar' ? 'border-primary' : '' }}" style="background: #f0f4ff;">
                            <div class="card-body p-2">
                                <span class="text-primary small font-weight-bold"><i class="fas fa-users mr-1"></i> FAMILIAR</span>
                                <h4 class="mb-0 font-weight-bold text-primary">{{ $totalesRutas['familiar'] }}</h4>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-md-2 col-6 mb-2">
                    <a href="{{ route('encuestas.index', ['alerta' => 'critica']) }}" class="text-decoration-none">
                        <div class="card text-center shadow-sm {{ $alertaFiltro === 'critica' ? 'border-danger' : '' }}" style="background: #ffebeb;">
                            <div class="card-body p-2">
                                <span class="text-danger small font-weight-bold"><i class="fas fa-exclamation-triangle mr-1"></i> ALERTAS</span>
                                <h4 class="mb-0 font-weight-bold text-danger">{{ $totalCriticas }}</h4>
                            </div>
                        </div>
                    </a>
                </div>
            </div>

            {{-- ══ LISTADO PRINCIPAL DE ENCUESTAS ══ --}}
            <div class="card card-outline card-secondary shadow-sm">
                <div class="card-header bg-white">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="card-title font-weight-bold mb-0">
                                <i class="fas fa-list-alt mr-2 text-secondary"></i>Expedientes Evaluados por la IA
                            </h5>
                        </div>
                        <div class="col-md-6">
                            <form method="GET" action="{{ route('encuestas.index') }}" class="d-flex justify-content-end">
                                @if($rutaFiltro) <input type="hidden" name="ruta" value="{{ $rutaFiltro }}"> @endif
                                @if($alertaFiltro) <input type="hidden" name="alerta" value="{{ $alertaFiltro }}"> @endif
                                <div class="input-group input-group-sm" style="max-width: 320px;">
                                    <input type="text" name="search" class="form-control" placeholder="Buscar por nombre o documento..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-secondary" type="submit"><i class="fas fa-search"></i></button>
                                        @if(request('search') || $rutaFiltro || $alertaFiltro)
                                            <a href="{{ route('encuestas.index') }}" class="btn btn-outline-danger" title="Limpiar filtros"><i class="fas fa-times"></i></a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase font-weight-bold">
                            <tr>
                                <th style="width: 250px;">Habitante de Calle</th>
                                <th>1.ª Ruta Sugerida (IA)</th>
                                <th>Decisión Profesional</th>
                                <th>Alertas Identificadas</th>
                                <th>Fecha & Evaluador</th>
                                <th class="text-right" style="width: 140px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($encuestas as $e)
                                @php
                                    $p = $e->prediccion_ia;
                                    $rutaKey = $e->ruta_sugerida;
                                    $esCritica = !empty($p['alertas']) && collect($p['alertas'])->contains('nivel', 'critica');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($e->habitante->image)
                                                <img src="{{ asset('uploads/habitante/'.$e->habitante->image) }}" class="rounded-circle mr-2" style="width: 44px; height: 44px; object-fit: cover;">
                                            @else
                                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mr-2 text-muted" style="width: 44px; height: 44px; border: 1px solid #ddd;">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong class="d-block text-dark">{{ $e->habitante->nombre }} {{ $e->habitante->apellido }}</strong>
                                                <span class="text-muted small">Doc: {{ $e->habitante->numerodocumento }} · {{ $e->habitante->barrio?->nombre ?? 'Sin barrio' }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <i class="{{ $iconos[$rutaKey] ?? 'fas fa-circle' }} mr-2 fa-lg"></i>
                                            <div>
                                                <strong class="d-block text-dark">{{ $rutas[$rutaKey] ?? ucfirst($rutaKey) }}</strong>
                                                <small class="badge {{ $esCritica ? 'badge-danger' : 'badge-primary' }}">
                                                    {{ round(($e->confianza_ia ?? 0.85) * 100) }}% urgencia
                                                </small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if($e->ruta_decidida)
                                            <span class="text-success font-weight-bold">
                                                <i class="fas fa-check-circle mr-1"></i> {{ $rutas[$e->ruta_decidida] ?? ucfirst($e->ruta_decidida) }}
                                            </span>
                                            @if($e->profesionalDecisor)
                                                <small class="d-block text-muted">Por: {{ $e->profesionalDecisor->name }}</small>
                                            @endif
                                        @else
                                            <span class="badge badge-warning">Pendiente de ratificar</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(!empty($p['alertas']))
                                            @foreach($p['alertas'] as $a)
                                                <span class="badge badge-{{ ($a['nivel'] ?? '') === 'critica' ? 'danger' : 'warning' }} mb-1 d-inline-block">
                                                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $a['titulo'] }}
                                                </span><br>
                                            @endforeach
                                        @else
                                            <span class="text-muted small"><i class="fas fa-shield-alt text-success mr-1"></i> Sin alertas críticas</span>
                                        @endif
                                    </td>

                                    <td class="small text-muted">
                                        <div>{{ optional($e->fecha_encuesta)->format('d/m/Y H:i') }}</div>
                                        <div>Por: {{ $e->encuestador?->name ?? 'Sistema' }}</div>
                                    </td>

                                    <td class="text-right">
                                        <a href="{{ route('habitantes.show', $e->habitante_id) }}" class="btn btn-outline-primary btn-sm" title="Ver ficha integral">
                                            <i class="fas fa-id-card"></i>
                                        </a>
                                        <a href="{{ route('encuestas.show', $e->id) }}" class="btn btn-outline-info btn-sm" title="Ver respuestas y modelo">
                                            <i class="fas fa-file-medical-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="fas fa-inbox fa-3x mb-2 d-block"></i>
                                        No se encontraron encuestas con los filtros seleccionados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($encuestas->hasPages())
                    <div class="card-footer bg-white d-flex justify-content-end">
                        {{ $encuestas->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>

        </div>
    </section>
</div>
@endsection
