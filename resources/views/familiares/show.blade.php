@extends('layouts.app')

@section('title', 'Detalle de Familiar - ' . $familiar->nombre)

@section('content')
<div class="content-wrapper">
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-id-badge text-primary mr-2"></i>Ficha del Familiar / Contacto
                </h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('familiares.index') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Volver a Familiares
                </a>
                @if(Auth::user()->rol != '0')
                    <a href="{{ route('familiares.edit', $familiar->id) }}" class="btn btn-primary shadow-sm ml-2">
                        <i class="fas fa-pencil-alt mr-1"></i> Editar
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @include('layouts.partial.msg')

        <div class="row">
            {{-- Columna 1: Datos del Familiar --}}
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card card-outline card-primary shadow-sm h-100" style="border-radius: 12px;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title font-weight-bold text-muted mb-0">
                            <i class="fas fa-user-circle text-primary mr-2"></i>Información del Familiar
                        </h5>
                        <span class="badge {{ $familiar->estado == '1' ? 'badge-success' : 'badge-danger' }} px-3 py-1">
                            {{ $familiar->estado == '1' ? 'Contacto Activo' : 'Contacto Inactivo' }}
                        </span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-4">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mr-3 font-weight-bold shadow"
                                 style="width: 64px; height: 64px; font-size: 1.6rem; min-width: 64px;">
                                {{ strtoupper(substr($familiar->nombre, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-weight-bold mb-1 text-dark">{{ $familiar->nombre }}</h3>
                                <span class="badge {{ $familiar->badge_color }} px-3 py-1 font-weight-normal" style="font-size: 0.95rem;">
                                    <i class="fas fa-heart text-danger mr-1"></i>{{ $familiar->parentezco }}
                                </span>
                            </div>
                        </div>

                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-muted"><i class="fas fa-phone-alt text-success mr-2"></i>Teléfono Celular:</span>
                                <div>
                                    <strong class="text-dark">{{ $familiar->celular }}</strong>
                                    <div class="mt-1 d-flex" style="gap: 6px;">
                                        <a href="tel:{{ $familiar->celular }}" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-phone mr-1"></i>Llamar
                                        </a>
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $familiar->celular);
                                        @endphp
                                        <a href="https://wa.me/57{{ $cleanPhone }}" target="_blank" class="btn btn-sm btn-outline-success">
                                            <i class="fab fa-whatsapp mr-1"></i>WhatsApp
                                        </a>
                                    </div>
                                </div>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-muted"><i class="fas fa-map-marker-alt text-danger mr-2"></i>Dirección / Residencia:</span>
                                <span class="font-weight-bold text-dark text-right">{{ $familiar->direccion ?? 'No especificada' }}</span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-muted"><i class="fas fa-calendar-check text-info mr-2"></i>Fecha de Registro:</span>
                                <span class="text-dark">{{ $familiar->created_at ? $familiar->created_at->format('d/m/Y h:i A') : 'N/A' }}</span>
                            </li>

                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span class="text-muted"><i class="fas fa-user-edit text-secondary mr-2"></i>Registrado por:</span>
                                <span class="text-dark">{{ $familiar->registrador?->name ?? 'Sistema AXIS' }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Columna 2: Habitante de Calle Vinculado --}}
            <div class="col-lg-6 col-md-12 mb-4">
                <div class="card card-outline card-info shadow-sm h-100" style="border-radius: 12px;">
                    <div class="card-header bg-white py-3">
                        <h5 class="card-title font-weight-bold text-muted mb-0">
                            <i class="fas fa-user text-info mr-2"></i>Habitante de Calle Asociado
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($familiar->habitante)
                            <div class="text-center mb-3">
                                @if(!empty($familiar->habitante->image) && file_exists(public_path('uploads/habitante/' . $familiar->habitante->image)))
                                    <img src="{{ asset('uploads/habitante/' . $familiar->habitante->image) }}" 
                                         alt="{{ $familiar->habitante->nombre }}" 
                                         class="img-thumbnail rounded-circle shadow-sm"
                                         style="width: 120px; height: 120px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center shadow-sm"
                                         style="width: 120px; height: 120px;">
                                        <i class="fas fa-user-slash fa-3x text-muted"></i>
                                    </div>
                                @endif
                                <h4 class="font-weight-bold mt-2 mb-0 text-dark">
                                    {{ $familiar->habitante->nombre }} {{ $familiar->habitante->apellido }}
                                </h4>
                                <span class="badge badge-secondary mt-1">
                                    {{ $familiar->habitante->tipodocumento?->nombre ?? 'Doc' }}: {{ $familiar->habitante->numerodocumento ?? 'Sin documento' }}
                                </span>
                            </div>

                            <ul class="list-group list-group-flush mb-4">
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted"><i class="fas fa-map-marked-alt text-primary mr-2"></i>Comuna y Barrio:</span>
                                    <span class="font-weight-bold text-dark text-right">
                                        {{ $familiar->habitante->comuna?->nombre ?? 'Comuna N/A' }} 
                                        • {{ $familiar->habitante->barrio?->nombre ?? 'Sin barrio' }}
                                    </span>
                                </li>

                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted"><i class="fas fa-heartbeat text-danger mr-2"></i>Evaluación IA y Rutas:</span>
                                    <div>
                                        @if($familiar->habitante->latestEncuesta)
                                            <span class="badge badge-warning text-dark font-weight-bold">
                                                <i class="fas fa-brain mr-1"></i>Ruta: {{ $familiar->habitante->latestEncuesta->nombre_ruta_prioritaria }}
                                            </span>
                                        @else
                                            <span class="badge badge-light border text-muted">Sin encuesta IA</span>
                                        @endif
                                    </div>
                                </li>

                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span class="text-muted"><i class="fas fa-info-circle text-info mr-2"></i>Descripción física / señas:</span>
                                    <span class="text-dark small text-right" style="max-width: 60%;">
                                        {{ Str::limit($familiar->habitante->descripcion ?? 'Sin descripción', 80) }}
                                    </span>
                                </li>
                            </ul>

                            <div class="text-center">
                                <a href="{{ route('habitantes.show', $familiar->habitante->id) }}" class="btn btn-outline-primary btn-block shadow-sm">
                                    <i class="fas fa-external-link-alt mr-1"></i> Ver Ficha Integral del Habitante
                                </a>
                            </div>
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-user-times fa-3x mb-3 text-secondary"></i>
                                <p class="mb-0">Este familiar no tiene un habitante de calle vinculado actualmente.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection
