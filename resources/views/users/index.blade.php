@extends('layouts.app')

@section('title','Listado De Usuarios')

@section('content')

<style>
    /* =========================
       RESPONSIVE USERS
    ========================= */

    .table-responsive-custom{
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .card-header-custom{
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    .btn-action{
        margin: 2px;
    }

    @media (max-width: 768px){

        .content-wrapper{
            padding: 0 !important;
        }

        .card-header{
            padding: 12px !important;
        }

        .card-header-custom{
            flex-direction: column;
            align-items: flex-start;
        }

        .card-header-custom h3{
            font-size: 1.2rem !important;
            margin: 0;
        }

        #example1{
            min-width: 750px;
            font-size: 13px;
        }

        #example1 th,
        #example1 td{
            white-space: nowrap;
            vertical-align: middle;
            padding: 8px;
        }

        .btn-sm{
            padding: 4px 8px;
            font-size: 12px;
        }

        .pagination{
            flex-wrap: wrap;
            justify-content: center;
        }

        .pagination li{
            margin: 2px;
        }

        .users-footer{
            flex-direction: column;
            gap: 12px;
            text-align: center;
        }

        .toggle.btn{
            min-width: 90px !important;
            min-height: 35px !important;
        }
    }
</style>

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

                        <div class="card-header bg-secondary">

                            <div class="card-header-custom">

                                <h3 style="font-size: 1.75rem; font-weight: 500;">
                                    @yield('title')
                                </h3>

                                @if(Auth::user()->rol == 1)
                                    <a href="{{ route('users.create') }}"
                                       class="btn btn-primary"
                                       title="Nuevo">
                                        <i class="fas fa-plus nav-icon"></i>
                                        Nuevo Usuario
                                    </a>
                                @endif

                            </div>

                        </div>

                        @include('components.search', ['route' => route('users.index')])

                        <div class="card-body">

                            <div class="table-responsive-custom">

                                <table id="example1"
                                       class="table table-bordered table-striped"
                                       style="width:100%">

                                    <thead class="text-primary">
                                        <tr>
                                            <th width="10px">Id</th>
                                            <th>Usuario</th>
                                            <th>Correo</th>
                                            <th>Rol</th>
                                            <th>Estado</th>
                                            <th width="120px">Acción</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @foreach($users as $user)

                                        <tr>

                                            <td>{{ $user->id }}</td>

                                            <td>{{ $user->name }}</td>

                                            <td>{{ $user->email }}</td>

                                            <td>
                                                @if($user->rol == 1)
                                                    <span class="badge badge-success">
                                                        Administrador
                                                    </span>
                                                @else
                                                    <span class="badge badge-secondary">
                                                        Usuario
                                                    </span>
                                                @endif
                                            </td>

                                            <td>

                                                @if(Auth::user()->rol == 1)

                                                <input
                                                    data-type="user"
                                                    data-id="{{$user->id}}"
                                                    class="toggle-class"
                                                    type="checkbox"
                                                    data-onstyle="success"
                                                    data-offstyle="danger"
                                                    data-toggle="toggle"
                                                    data-on="Activo"
                                                    data-off="Inactivo"
                                                    {{ $user->estado ? 'checked' : '' }}>

                                                @else

                                                    @if($user->estado)
                                                        <span class="badge badge-success">
                                                            Activo
                                                        </span>
                                                    @else
                                                        <span class="badge badge-danger">
                                                            Inactivo
                                                        </span>
                                                    @endif

                                                @endif

                                            </td>

                                            <td>

                                                @if(Auth::user()->rol == 1)

                                                <a href="{{ route('users.edit',$user) }}"
                                                   class="btn btn-info btn-sm btn-action"
                                                   title="Editar">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>

                                                <form class="d-inline delete-form"
                                                      action="{{ route('users.destroy', $user) }}"
                                                      method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm btn-action"
                                                            title="Eliminar">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>

                                                </form>

                                                @else

                                                    <span class="text-muted">
                                                        Sin permisos
                                                    </span>

                                                @endif

                                            </td>

                                        </tr>

                                        @endforeach

                                    </tbody>

                                </table>

                            </div>

                            <div class="d-flex justify-content-between align-items-center mt-3 users-footer">

                                <div>

                                    @if ($users->total() > 0)

                                    <p class="small text-muted mb-0">
                                        {{ __('Mostrando') }}
                                        <span class="fw-semibold">{{ $users->firstItem() }}</span>
                                        {{ __('a') }}
                                        <span class="fw-semibold">{{ $users->lastItem() }}</span>
                                        {{ __('de') }}
                                        <span class="fw-semibold">{{ $users->total() }}</span>
                                        {{ __('resultados') }}
                                    </p>

                                    @endif

                                </div>

                                <div>
                                    {{ $users->appends([
                                        'search' => request('search'),
                                        'per_page' => request('per_page')
                                    ])->links('pagination::bootstrap-4') }}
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
            const pais_id = $(this).data('id');

            $.ajax({
                type: "GET",
                dataType: "json",
                url: "{{ route('cambioestadouser') }}",
                data: {
                    'estado': estado,
                    'id': pais_id,
                },

                success: function (data) {
                    toastr.success(data.success);
                },

                error: function () {
                    toastr.error('No se pudo actualizar el estado.');
                }
            });

        });

    });
</script>

@endpush