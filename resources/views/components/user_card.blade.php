<div class="col-md-4 mb-4 d-flex">
    <div class="card text-center p-3 w-100 d-flex flex-column">

        {{-- Imagen con altura fija --}}
        <div style="height: 160px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
            @if($habitante->image)
            <img src="{{ asset('uploads/habitante/'.$habitante->image) }}"
                alt="{{ $habitante->nombre }}"
                style="width: 150px; height: 150px; object-fit: cover; object-position: top; border-radius: 50%;">
            @else
            <div style="width:150px; height:150px; border-radius:50%; background:#e9ecef; display:flex; align-items:center; justify-content:center;">
                <i class="fas fa-user fa-3x text-muted"></i>
            </div>
            @endif
        </div>

        {{-- Nombre --}}
        <h5 class="mt-2 mb-1">{{ $habitante->nombre }} {{ $habitante->apellido }}</h5>

        {{-- Estado de culminación o avance --}}
        @if($habitante->proceso_aprobado)
            <div class="mb-1">
                <span class="badge badge-warning text-dark font-weight-bold shadow-sm" style="font-size: 0.78rem;">
                    <i class="fas fa-trophy mr-1"></i>Egresado Exitoso (100%)
                </span>
            </div>
        @elseif($habitante->rutas_completadas_count > 0)
            <div class="mb-1">
                <span class="badge badge-info font-weight-normal" style="font-size: 0.75rem;">
                    <i class="fas fa-tasks mr-1"></i>Avance: {{ $habitante->porcentaje_avance }}% ({{ $habitante->rutas_completadas_count }}/5)
                </span>
            </div>
        @endif

        {{-- Descripción con altura fija y scroll oculto --}}
        <p class="text-muted small flex-grow-1"
            style="overflow: hidden; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
            {{ $habitante->descripcion }}
        </p>

        {{-- Toggle --}}
        <div class="d-flex justify-content-center my-2">

        @if(Auth::user()->rol != '0')

            <input data-type="habitante" data-id="{{ $habitante->id }}"
                class="toggle-class" type="checkbox"
                data-onstyle="success" data-offstyle="danger"
                data-toggle="toggle" data-on="Activo" data-off="Inactivo"
                {{ $habitante->estado ? 'checked' : '' }}>

                @endif

        </div>

        {{-- Botones siempre al fondo --}}
        <div class="d-flex justify-content-center mt-auto gap-1">
            @if(Auth::user()->rol != '0')
            <a href="{{ route('habitantes.edit', $habitante->id) }}"
                class="btn btn-info btn-sm mx-1" title="Editar">
                <i class="fas fa-pencil-alt"></i>
            </a>
            @endif

            <a href="{{ route('habitantes.show', $habitante->id) }}"
                class="btn btn-primary btn-sm mx-1" title="Ver">
                <i class="fas fa-eye"></i>
            </a>

            <a href="{{ route('encuestas.create', $habitante->id) }}"
                class="btn btn-warning btn-sm mx-1" title="Encuesta y Ruta IA">
                <i class="fas fa-robot"></i>
            </a>

            @if(Auth::user()->rol != '0')
            <form action="{{ route('habitantes.destroy', $habitante->id) }}"
                method="POST" class="d-inline delete-form">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </form>
            @endif
        </div>

    </div>
</div>