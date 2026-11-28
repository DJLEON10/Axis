@extends('layouts.app')

@section('title', 'Vincular Familiar / Red de Apoyo')

@section('content')
<div class="content-wrapper">
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">
                    <i class="fas fa-user-plus text-primary mr-2"></i>Vincular Familiar
                </h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('familiares.index') }}" class="btn btn-outline-secondary shadow-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Volver al Listado
                </a>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        @include('layouts.partial.msg')

        <div class="card card-outline card-primary shadow-sm" style="border-radius: 12px;">
            <div class="card-header bg-white py-3">
                <h5 class="card-title font-weight-bold text-muted mb-0">
                    <i class="fas fa-id-card-alt mr-2 text-primary"></i>Datos del Familiar o Red de Apoyo
                </h5>
            </div>

            <form method="POST" action="{{ route('familiares.store') }}">
                @csrf
                <div class="card-body">
                    <div class="row">
                        {{-- Habitante --}}
                        <div class="col-md-6 col-12 mb-3">
                            <div class="form-group">
                                <label class="font-weight-bold" for="habitante_id">
                                    <i class="fas fa-user text-primary mr-1"></i>Habitante de Calle Vinculado <span class="text-danger">*</span>
                                </label>
                                <select class="form-control select2 @error('habitante_id') is-invalid @enderror" name="habitante_id" id="habitante_id" required>
                                    <option value="">-- Seleccione el Habitante --</option>
                                    @foreach($habitantes as $habitante)
                                        <option value="{{ $habitante->id }}" {{ old('habitante_id', request('habitante_id')) == $habitante->id ? 'selected' : '' }}>
                                            {{ $habitante->nombre }} {{ $habitante->apellido }} (Doc: {{ $habitante->numerodocumento ?? 'S/D' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('habitante_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Nombre del familiar --}}
                        <div class="col-md-6 col-12 mb-3">
                            <div class="form-group">
                                <label class="font-weight-bold" for="nombre">
                                    <i class="fas fa-user-tag text-info mr-1"></i>Nombre Completo del Familiar <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    </div>
                                    <input type="text" class="form-control @error('nombre') is-invalid @enderror" 
                                           name="nombre" id="nombre" placeholder="Ej. Carolina Pérez Gómez" 
                                           autocomplete="off" value="{{ old('nombre') }}" required>
                                    @error('nombre')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Parentesco --}}
                        <div class="col-md-4 col-12 mb-3">
                            <div class="form-group">
                                <label class="font-weight-bold" for="parentezco">
                                    <i class="fas fa-heart text-danger mr-1"></i>Parentesco / Vínculo <span class="text-danger">*</span>
                                </label>
                                <select class="form-control @error('parentezco') is-invalid @enderror" name="parentezco" id="parentezco" required>
                                    <option value="">-- Seleccione Parentesco --</option>
                                    @php
                                        $parentescos = ['Madre', 'Padre', 'Hermano/a', 'Hijo/a', 'Cónyuge/Pareja', 'Tío/a', 'Primo/a', 'Sobrino/a', 'Abuelo/a', 'Amigo/a Cercano', 'Otro'];
                                    @endphp
                                    @foreach($parentescos as $p)
                                        <option value="{{ $p }}" {{ old('parentezco') == $p ? 'selected' : '' }}>{{ $p }}</option>
                                    @endforeach
                                </select>
                                @error('parentezco')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        {{-- Teléfono Celular --}}
                        <div class="col-md-4 col-12 mb-3">
                            <div class="form-group">
                                <label class="font-weight-bold" for="celular">
                                    <i class="fas fa-phone-alt text-success mr-1"></i>Teléfono Celular <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    </div>
                                    <input type="text" class="form-control @error('celular') is-invalid @enderror" 
                                           name="celular" id="celular" placeholder="Ej. 3101234567" 
                                           autocomplete="off" value="{{ old('celular') }}" required>
                                    @error('celular')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Dirección --}}
                        <div class="col-md-4 col-12 mb-3">
                            <div class="form-group">
                                <label class="font-weight-bold" for="direccion">
                                    <i class="fas fa-map-marker-alt text-danger mr-1"></i>Dirección / Barrio de Residencia <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="fas fa-home"></i></span>
                                    </div>
                                    <input type="text" class="form-control @error('direccion') is-invalid @enderror" 
                                           name="direccion" id="direccion" placeholder="Ej. Cra 15 # 22-10 Barrio Centro" 
                                           autocomplete="off" value="{{ old('direccion') }}" required>
                                    @error('direccion')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="estado" value="1">
                    <input type="hidden" name="registradopor" value="{{ Auth::id() }}">
                </div>

                <div class="card-footer bg-light py-3">
                    <div class="d-flex justify-content-end" style="gap: 10px;">
                        <a href="{{ route('familiares.index') }}" class="btn btn-secondary px-4">
                            <i class="fas fa-times mr-1"></i> Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="fas fa-save mr-1"></i> Guardar Familiar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>
</div>
@endsection
