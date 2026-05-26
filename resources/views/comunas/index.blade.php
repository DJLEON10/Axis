@extends('layouts.app')

@section('title','Listado De Comunas')

@section('content')

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid"></div>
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
                                <a href="{{ route('comunas.create') }}" class="btn btn-primary float-right" title="Nuevo"><i class="fas fa-plus nav-icon"></i></a>
                            @endif
                        </div>
                        @include('components.search', ['route' => route('comunas.index')])
                        <div class="card-body">

                            {{-- TABLA: PC y tablet --}}
                            <div class="d-none d-md-block">
                                <table id="example1" class="table table-bordered table-hover" style="width:100%">
                                    <thead class="text-primary">
                                        <tr>
                                            <th width="10px">ID</th>
                                            <th>Comuna</th>
                                            <th width="60px">Estado</th>
                                            <th width="90px">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($comunas as $comuna)
                                        <tr>
                                            <td>{{ $comuna->id }}</td>
                                            <td>{{ $comuna->nombre }}</td>
                                            @if(Auth::user()->rol != '0')
                                            <td>
                                                <input data-type="comuna" data-id="{{$comuna->id}}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger"
                                                data-toggle="toggle" data-on="Activo" data-off="Inactivo" {{ $comuna->estado ? 'checked' : '' }}>
                                            </td>
                                            <td>
                                                <a href="{{ route('comunas.edit',$comuna->id) }}" class="btn btn-info btn-sm" title="Editar"><i class="fas fa-pencil-alt"></i></a>
                                                <form class="d-inline delete-form" action="{{ route('comunas.destroy', $comuna) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </td>
                                            @endif
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- TARJETAS: móvil --}}
                            <div class="d-md-none">
                                @foreach($comunas as $comuna)
                                <div class="card mb-3 border" style="border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.08);">
                                    <div class="card-body py-3 px-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <span class="badge badge-secondary mr-1">#{{ $comuna->id }}</span>
                                                <strong style="font-size: 1rem;">{{ $comuna->nombre }}</strong>
                                            </div>
                                            @if(Auth::user()->rol != '0')
                                            <input data-type="comuna" data-id="{{ $comuna->id }}"
                                                class="toggle-class" type="checkbox"
                                                data-onstyle="success" data-offstyle="danger"
                                                data-toggle="toggle" data-on="Activo" data-off="Inactivo"
                                                {{ $comuna->estado ? 'checked' : '' }}>
                                            @endif
                                        </div>
                                        @if(Auth::user()->rol != '0')
                                        <div class="d-flex" style="gap: 8px;">
                                            <a href="{{ route('comunas.edit', $comuna->id) }}" class="btn btn-info btn-sm flex-fill text-center">
                                                <i class="fas fa-pencil-alt mr-1"></i> Editar
                                            </a>
                                            <form class="delete-form flex-fill" action="{{ route('comunas.destroy', $comuna) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm w-100">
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
                                @if ($comunas->total() > 0)
                                    <p class="small text-muted mb-0">
                                        {{ __('Mostrando') }}
                                        <span class="fw-semibold">{{ $comunas->firstItem() }}</span>
                                        {{ __('a') }}
                                        <span class="fw-semibold">{{ $comunas->lastItem() }}</span>
                                        {{ __('de') }}
                                        <span class="fw-semibold">{{ $comunas->total() }}</span>
                                        {{ __('resultados') }}
                                    </p>
                                @endif
                                <div>
                                    {{ $comunas->appends(['search' => request('search'), 'per_page' => request('per_page')])->links('pagination::bootstrap-4') }}
                                </div>
                            </div>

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
        $('.toggle-class').change(function () {
            const estado = $(this).prop('checked') ? 1 : 0;
            const comuna_id = $(this).data('id'); {{-- ✅ corregido: era pais_id --}}
            $.ajax({
                type: "GET",
                dataType: "json",
                url: "{{ route('cambioestadocomuna') }}",
                data: { 'estado': estado, 'id': comuna_id },
                success: function (data) { toastr.success(data.success); },
                error: function () { toastr.error('No se pudo actualizar el estado.'); }
            });
        });
    });
</script>
@endpush