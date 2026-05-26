@extends('layouts.app')

@section('title','Listado De Familiares')

@section('content')

    <section class="content-header" style="text-align: right;">
        <div class="container-fluid">
        </div>
    </section>
    @include('layouts.partial.msg')
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-secondary" style="font-size: 1.75rem;font-weight: 500; line-height: 1.2; margin-bottom: 0.5rem;">
                            @yield('title')
                            @if(Auth::user()->rol != '0')
                                <a href="{{ route('familiares.create') }}" class="btn btn-primary float-right" title="Nuevo">
                                    <i class="fas fa-plus nav-icon"></i>
                                </a>
                            @endif
                        </div>
                        @include('components.search', ['route' => route('familiares.index')])
                        <div class="card-body">

                            {{-- TABLA: solo PC y tablet (>= 768px) --}}
                            <div class="d-none d-md-block">
                                <table id="example1" class="table table-bordered table-hover" style="width:100%">
                                    <thead class="text-primary">
                                        <th width="10px">ID</th>
                                        <th>Nombre</th>
                                        <th>Parentezco</th>
                                        <th>Habitante</th>
                                        <th width="60px">Estado</th>
                                        <th width="90px">Acción</th>
                                    </thead>
                                    <tbody>
                                        @foreach($familiares as $familiar)
                                        <tr>
                                            <td>{{ $familiar->id }}</td>
                                            <td>{{ $familiar->nombre }}</td>
                                            <td>{{ $familiar->parentezco }}</td>
                                            <td>{{ $familiar->habitante->nombre }}</td>
                                            <td>
                                                <input data-type="familiar" data-id="{{$familiar->id}}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger"
                                                data-toggle="toggle" data-on="Activo" data-off="Inactivo" {{ $familiar->estado ? 'checked' : '' }}>
                                            </td>
                                            <td>
                                                @if(Auth::user()->rol != '0')
                                                    <a href="{{ route('familiares.edit',$familiar->id) }}" class="btn btn-info btn-sm" title="Editar"><i class="fas fa-pencil-alt"></i></a>
                                                    <a href="{{ route('familiares.show', $familiar->id) }}" class="btn btn-primary btn-sm" title="Ver"><i class="fas fa-eye"></i></a>
                                                    <form class="d-inline delete-form" action="{{ route('familiares.destroy', $familiar) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- TARJETAS: solo móvil (< 768px) --}}
                            <div class="d-md-none">
                                @foreach($familiares as $familiar)
                                <div class="card mb-3 border" style="border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                                    <div class="card-body py-3 px-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <span class="badge badge-secondary mr-1">#{{ $familiar->id }}</span>
                                                <strong style="font-size: 1rem;">{{ $familiar->nombre }}</strong>
                                            </div>
                                            <input data-type="familiar" data-id="{{ $familiar->id }}"
                                                class="toggle-class" type="checkbox"
                                                data-onstyle="success" data-offstyle="danger"
                                                data-toggle="toggle" data-on="Activo" data-off="Inactivo"
                                                {{ $familiar->estado ? 'checked' : '' }}>
                                        </div>
                                        <div class="mb-2" style="font-size: 0.9rem; color: #555;">
                                            <div><i class="fas fa-heart mr-1 text-danger"></i> <strong>Parentesco:</strong> {{ $familiar->parentezco }}</div>
                                            <div class="mt-1"><i class="fas fa-user mr-1 text-primary"></i> <strong>Habitante:</strong> {{ $familiar->habitante->nombre }}</div>
                                        </div>
                                        @if(Auth::user()->rol != '0')
                                        <div class="d-flex" style="gap: 8px; flex-wrap: wrap;">
                                            <a href="{{ route('familiares.edit', $familiar->id) }}" class="btn btn-info btn-sm flex-fill text-center" title="Editar">
                                                <i class="fas fa-pencil-alt mr-1"></i> Editar
                                            </a>
                                            <a href="{{ route('familiares.show', $familiar->id) }}" class="btn btn-primary btn-sm flex-fill text-center" title="Ver">
                                                <i class="fas fa-eye mr-1"></i> Ver
                                            </a>
                                            <form class="delete-form flex-fill" action="{{ route('familiares.destroy', $familiar) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm w-100" title="Eliminar">
                                                    <i class="fas fa-trash-alt mr-1"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            {{-- Paginación --}}
                            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3" style="gap: 8px;">
                                @if ($familiares->total() > 0)
                                    <p class="small text-muted mb-0">
                                        {{ __('Mostrando') }}
                                        <span class="fw-semibold">{{ $familiares->firstItem() }}</span>
                                        {{ __('a') }}
                                        <span class="fw-semibold">{{ $familiares->lastItem() }}</span>
                                        {{ __('de') }}
                                        <span class="fw-semibold">{{ $familiares->total() }}</span>
                                        {{ __('resultados') }}
                                    </p>
                                @endif
                                <div>
                                    {{ $familiares->appends(['search' => request('search'), 'per_page' => request('per_page')])->links('pagination::bootstrap-4') }}
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.toggle-class').change(function () {
            const estado = $(this).prop('checked') ? 1 : 0;
            const pais_id = $(this).data('id');
            $.ajax({
                type: "GET",
                dataType: "json",
                url: "{{ route('cambioestadofamiliar') }}",
                data: { 'estado': estado, 'id': pais_id },
                success: function (data) { toastr.success(data.success); },
                error: function () { toastr.error('No se pudo actualizar el estado.'); }
            });
        });
    });
</script>
@endpush