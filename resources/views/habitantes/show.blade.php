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

                        <div class="card-header bg-secondary">
                            <h3>@yield('title')</h3>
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

                                            // Centra el mapa automáticamente en el barrio
                                            map.fitBounds(capa.getBounds());

                                            capa.bindPopup(
                                                '<b>{{ $barrio->nombre }}</b>' +
                                                '<br>{{ $habitante->nombre }} {{ $habitante->apellido }}'
                                            ).openPopup();

                                            @else
                                            // Si no hay GeoJSON, muestra marcador genérico en Ocaña
                                            L.marker([8.2371, -73.3562])
                                                .addTo(map)
                                                .bindPopup(
                                                    '<b>{{ $barrio ? $barrio->nombre : "Sin barrio asignado" }}</b>' +
                                                    '<br>Mapa no disponible para este barrio.'
                                                )
                                                .openPopup();
                                            @endif
                                        })();
                                    </script>
                                </div>
                            </div>
                            {{-- ══ FIN MAPA ══ --}}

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