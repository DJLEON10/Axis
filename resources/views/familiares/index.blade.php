@extends('layouts.app')

@section('title', 'Red de Apoyo y Familiares')

@section('content')
<div class="content-wrapper">
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-users text-primary mr-2"></i>Red de Apoyo y Familiares
                </h1>
            </div>
            <div class="col-sm-6 text-right">
                @if(Auth::user()->rol != '0')
                    <a href="{{ route('familiares.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-user-plus mr-1"></i> Vincular Nuevo Familiar
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @include('layouts.partial.msg')

        <div class="card card-outline card-primary shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="card-title font-weight-bold text-muted mb-0">
                            Registros de Contacto Familiar (Total: {{ $familiares->total() }})
                        </h5>
                    </div>
                    <div class="col-md-6">
                        @include('components.search', ['route' => route('familiares.index')])
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                {{-- TABLA: solo PC y tablet (>= 768px) --}}
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="bg-light text-secondary">
                            <tr>
                                <th style="width: 60px;" class="text-center">#</th>
                                <th>Familiar / Contacto</th>
                                <th>Parentesco</th>
                                <th>Habitante Vinculado</th>
                                <th>Contacto / Ubicación</th>
                                <th style="width: 100px;" class="text-center">Estado</th>
                                <th style="width: 130px;" class="text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($familiares as $familiar)
                                <tr>
                                    <td class="text-center font-weight-bold text-muted">
                                        #{{ $familiar->id }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mr-2 font-weight-bold shadow-sm"
                                                 style="width: 38px; height: 38px; min-width: 38px;">
                                                {{ strtoupper(substr($familiar->nombre, 0, 1)) }}
                                            </div>
                                            <div>
                                                <strong class="d-block text-dark">{{ $familiar->nombre }}</strong>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-alt mr-1"></i>{{ $familiar->created_at ? $familiar->created_at->format('d/m/Y') : 'N/A' }}
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge {{ $familiar->badge_color }} px-2 py-1 font-weight-normal" style="font-size: 0.88rem;">
                                            <i class="fas fa-heart text-danger mr-1"></i>{{ $familiar->parentezco }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($familiar->habitante)
                                            <a href="{{ route('habitantes.show', $familiar->habitante->id) }}" class="text-primary font-weight-bold" title="Ver ficha del habitante">
                                                <i class="fas fa-user-tag mr-1"></i>{{ $familiar->habitante->nombre }} {{ $familiar->habitante->apellido }}
                                            </a>
                                            <br>
                                            <small class="text-muted">
                                                Doc: {{ $familiar->habitante->numerodocumento ?? 'S/D' }}
                                                @if($familiar->habitante->barrio)
                                                    • {{ $familiar->habitante->barrio->nombre }}
                                                @endif
                                            </small>
                                        @else
                                            <span class="text-muted font-italic">Sin habitante asociado</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <a href="tel:{{ $familiar->celular }}" class="badge badge-success px-2 py-1 text-decoration-none">
                                                <i class="fas fa-phone-alt mr-1"></i>{{ $familiar->celular }}
                                            </a>
                                        </div>
                                        <small class="text-muted d-block mt-1">
                                            <i class="fas fa-map-marker-alt text-danger mr-1"></i>{{ $familiar->direccion ?? 'Sin dirección' }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <input data-id="{{ $familiar->id }}" class="toggle-class" type="checkbox"
                                               data-onstyle="success" data-offstyle="danger" data-size="xs"
                                               data-toggle="toggle" data-on="Activo" data-off="Inactivo"
                                               {{ $familiar->estado == '1' ? 'checked' : '' }}>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('familiares.show', $familiar->id) }}" class="btn btn-outline-info" title="Ver detalle">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(Auth::user()->rol != '0')
                                                <a href="{{ route('familiares.edit', $familiar->id) }}" class="btn btn-outline-primary" title="Editar">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                                <form class="d-inline delete-form" action="{{ route('familiares.destroy', $familiar) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-outline-danger btn-eliminar" title="Eliminar">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-user-slash fa-2x mb-2 d-block text-secondary"></i>
                                        No se encontraron familiares registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- TARJETAS: solo móvil (< 768px) --}}
                <div class="d-md-none p-3">
                    @forelse($familiares as $familiar)
                        <div class="card mb-3 border shadow-sm" style="border-radius: 12px; overflow: hidden;">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                                <div>
                                    <span class="badge badge-secondary mr-1">#{{ $familiar->id }}</span>
                                    <strong class="text-dark">{{ $familiar->nombre }}</strong>
                                </div>
                                <input data-id="{{ $familiar->id }}" class="toggle-class" type="checkbox"
                                       data-onstyle="success" data-offstyle="danger" data-size="xs"
                                       data-toggle="toggle" data-on="Activo" data-off="Inactivo"
                                       {{ $familiar->estado == '1' ? 'checked' : '' }}>
                            </div>
                            <div class="card-body py-2 px-3">
                                <div class="mb-2">
                                    <span class="badge {{ $familiar->badge_color }} px-2 py-1">
                                        <i class="fas fa-heart text-danger mr-1"></i>{{ $familiar->parentezco }}
                                    </span>
                                </div>
                                <div class="small text-muted mb-1">
                                    <i class="fas fa-user text-primary mr-1"></i> <strong>Habitante:</strong>
                                    @if($familiar->habitante)
                                        <a href="{{ route('habitantes.show', $familiar->habitante->id) }}" class="font-weight-bold">
                                            {{ $familiar->habitante->nombre }} {{ $familiar->habitante->apellido }}
                                        </a>
                                    @else
                                        <span>Sin asignar</span>
                                    @endif
                                </div>
                                <div class="small text-muted mb-1">
                                    <i class="fas fa-phone-alt text-success mr-1"></i> <strong>Celular:</strong>
                                    <a href="tel:{{ $familiar->celular }}">{{ $familiar->celular }}</a>
                                </div>
                                <div class="small text-muted mb-2">
                                    <i class="fas fa-map-marker-alt text-danger mr-1"></i> <strong>Dirección:</strong>
                                    {{ $familiar->direccion ?? 'Sin dirección' }}
                                </div>

                                <div class="d-flex" style="gap: 6px;">
                                    <a href="{{ route('familiares.show', $familiar->id) }}" class="btn btn-info btn-sm flex-fill">
                                        <i class="fas fa-eye mr-1"></i> Ver
                                    </a>
                                    @if(Auth::user()->rol != '0')
                                        <a href="{{ route('familiares.edit', $familiar->id) }}" class="btn btn-primary btn-sm flex-fill">
                                            <i class="fas fa-pencil-alt mr-1"></i> Editar
                                        </a>
                                        <form class="delete-form" action="{{ route('familiares.destroy', $familiar) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-danger btn-sm btn-eliminar">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-user-slash fa-2x mb-2 d-block"></i>
                            No se encontraron registros.
                        </div>
                    @endforelse
                </div>

                {{-- Paginación --}}
                <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap">
                    @if ($familiares->total() > 0)
                        <p class="small text-muted mb-0">
                            Mostrando <span class="font-weight-bold">{{ $familiares->firstItem() }}</span>
                            a <span class="font-weight-bold">{{ $familiares->lastItem() }}</span>
                            de <span class="font-weight-bold">{{ $familiares->total() }}</span> resultados
                        </p>
                    @endif
                    <div>
                        {{ $familiares->appends(['search' => request('search'), 'per_page' => request('per_page')])->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        // Toggle de estado con feedback claro
        $(document).on('change', '.toggle-class', function () {
            const estado = $(this).prop('checked') ? 1 : 0;
            const id = $(this).data('id');
            const toggleElement = $(this);

            $.ajax({
                type: "GET",
                dataType: "json",
                url: "{{ route('cambioestadofamiliar') }}",
                data: { 'estado': estado, 'id': id },
                success: function (data) {
                    if (typeof toastr !== 'undefined') {
                        toastr.success(data.success || 'Estado actualizado correctamente.');
                    }
                },
                error: function () {
                    if (typeof toastr !== 'undefined') {
                        toastr.error('No se pudo actualizar el estado del familiar.');
                    }
                    toggleElement.bootstrapToggle('toggle');
                }
            });
        });

        // Confirmación para eliminar
        $('.btn-eliminar').click(function(e) {
            e.preventDefault();
            const form = $(this).closest('form');
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: '¿Eliminar familiar?',
                    text: 'Esta acción no se puede deshacer.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            } else {
                if (confirm('¿Está seguro de eliminar este familiar?')) {
                    form.submit();
                }
            }
        });
    });
</script>
@endpush
