@extends('layouts.app')

@section('title', 'Encuesta de Caracterización y Triaje de Rutas IA')

@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">
                        <i class="fas fa-clipboard-list text-primary mr-2"></i>Encuesta de Caracterización
                    </h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('habitantes.show', $habitante->id) }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left mr-1"></i> Volver a la Ficha
                    </a>
                </div>
            </div>
        </div>
    </section>

    @include('layouts.partial.msg')

    <section class="content pb-4">
        <div class="container-fluid">

            {{-- ══ CABECERA: DATOS DEL HABITANTE ══ --}}
            <div class="card card-primary card-outline shadow-sm mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto text-center">
                            @if($habitante->image)
                                <img src="{{ asset('uploads/habitante/'.$habitante->image) }}"
                                     alt="{{ $habitante->nombre }}"
                                     class="rounded-circle img-thumbnail"
                                     style="width: 80px; height: 80px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light d-flex align-items-center justify-content-center"
                                     style="width: 80px; height: 80px; border: 2px solid #dee2e6;">
                                    <i class="fas fa-user fa-2x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col">
                            <h4 class="mb-1 text-primary font-weight-bold">{{ $habitante->nombre }} {{ $habitante->apellido }}</h4>
                            <p class="mb-0 text-muted">
                                <strong>Documento:</strong> {{ $habitante->tipodocumento?->nombre ?? 'Doc' }}: {{ $habitante->numerodocumento }} &nbsp;|&nbsp;
                                <strong>Ubicación:</strong> {{ $habitante->ciudad?->nombre ?? 'N/A' }}, Comuna {{ $habitante->comuna?->nombre ?? 'N/A' }}, Barrio {{ $habitante->barrio?->nombre ?? 'N/A' }}
                            </p>
                            <span class="badge badge-info mt-1">
                                <i class="fas fa-robot mr-1"></i> Esta evaluación alimentará el modelo de IA para determinar el orden de atención
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('encuestas.store', $habitante->id) }}">
                @csrf

                {{-- ══ 0. CONTEXTO E IDENTIFICACIÓN ══ --}}
                <div class="card card-outline card-secondary shadow-sm mb-3">
                    <div class="card-header bg-light">
                        <h5 class="card-title font-weight-bold mb-0 text-secondary">
                            <i class="fas fa-id-card mr-2"></i>Contexto Inicial e Identificación
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Tiempo viviendo en calle <span class="text-danger">*</span></label>
                                    <select name="tiempo_en_calle" class="form-control" required>
                                        <option value="menos_6_meses" {{ old('tiempo_en_calle') == 'menos_6_meses' ? 'selected' : '' }}>Menos de 6 meses (Reciente)</option>
                                        <option value="6_a_12_meses" {{ old('tiempo_en_calle') == '6_a_12_meses' ? 'selected' : '' }}>De 6 a 12 meses</option>
                                        <option value="1_a_5_anos" {{ old('tiempo_en_calle') == '1_a_5_anos' ? 'selected' : '' }}>De 1 a 5 años</option>
                                        <option value="mas_5_anos" {{ old('tiempo_en_calle') == 'mas_5_anos' ? 'selected' : '' }}>Más de 5 años (Crónico)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>¿Porta Cédula Física Vigente? <span class="text-danger">*</span></label>
                                    <select name="tiene_cedula_fisica" class="form-control" required>
                                        <option value="1" {{ old('tiene_cedula_fisica', '0') == '1' ? 'selected' : '' }}>Sí, la tiene en físico</option>
                                        <option value="0" {{ old('tiene_cedula_fisica', '0') == '0' ? 'selected' : '' }}>No / Indocumentado / Pérdida</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Afiliación al Sistema de Salud (EPS/Sisbén) <span class="text-danger">*</span></label>
                                    <select name="eps_activa" class="form-control" required>
                                        <option value="si" {{ old('eps_activa') == 'si' ? 'selected' : '' }}>Activo en Régimen Subsidiado / Contributivo</option>
                                        <option value="no" {{ old('eps_activa') == 'no' ? 'selected' : '' }}>Sin afiliación activa</option>
                                        <option value="no_sabe" {{ old('eps_activa') == 'no_sabe' ? 'selected' : '' }}>No sabe / En verificación</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ 1. DIMENSIÓN MÉDICA Y SALUD FÍSICA ══ --}}
                <div class="card card-outline card-danger shadow-sm mb-3">
                    <div class="card-header" style="background-color: #fdf2f2;">
                        <h5 class="card-title font-weight-bold mb-0 text-danger">
                            <i class="fas fa-heartbeat mr-2"></i>1. Dimensión Médica y Salud Física
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">¿Presenta heridas abiertas, quemaduras o infecciones visibles? <span class="text-danger">*</span></label>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="heridas_si" name="heridas_graves" value="1" class="custom-control-input" {{ old('heridas_graves') == '1' ? 'checked' : '' }} required>
                                        <label class="custom-control-label text-danger font-weight-bold" for="heridas_si">SÍ (Requiere curación/atención médica inmediata)</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="heridas_no" name="heridas_graves" value="0" class="custom-control-input" {{ old('heridas_graves', '0') == '0' ? 'checked' : '' }} required>
                                        <label class="custom-control-label" for="heridas_no">NO presenta lesiones graves evidentes</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Escala de Dolor Físico e Incapacidad de Movilidad (0 a 10) <span class="text-danger">*</span></label>
                                    <input type="range" class="custom-range" min="0" max="10" step="1" id="dolorRange" name="dolor_movilidad" value="{{ old('dolor_movilidad', 0) }}" oninput="document.getElementById('dolorVal').innerText = this.value">
                                    <div class="d-flex justify-content-between text-muted small">
                                        <span>0 (Sin dolor / camina bien)</span>
                                        <span class="badge badge-danger p-2 font-weight-bold" style="font-size: 1rem;" id="dolorVal">{{ old('dolor_movilidad', 0) }}</span>
                                        <span>10 (Dolor insoportable / no puede caminar)</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Síntomas Respiratorios Crónicos (Tos > 15 días / Sospecha TBC) <span class="text-danger">*</span></label>
                                    <select name="sintomas_respiratorios" class="form-control" required>
                                        <option value="0" {{ old('sintomas_respiratorios', '0') == '0' ? 'selected' : '' }}>No presenta tos crónica</option>
                                        <option value="1" {{ old('sintomas_respiratorios') == '1' ? 'selected' : '' }}>Sí, tose constantemente / expectoración</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Estado Nutricional Aparente <span class="text-danger">*</span></label>
                                    <select name="estado_nutricional" class="form-control" required>
                                        <option value="bueno" {{ old('estado_nutricional') == 'bueno' ? 'selected' : '' }}>Aceptable / Bueno</option>
                                        <option value="regular" {{ old('estado_nutricional', 'regular') == 'regular' ? 'selected' : '' }}>Regular / Delgado</option>
                                        <option value="desnutricion_severa" {{ old('estado_nutricional') == 'desnutricion_severa' ? 'selected' : '' }}>Desnutrición severa evidente</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Enfermedades Crónicas Diagnosticadas</label>
                                    <input type="text" name="enfermedades_cronicas" class="form-control" placeholder="Ej: VIH, Diabetes, Hipertensión, Ninguna" value="{{ old('enfermedades_cronicas') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ 2. DIMENSIÓN PSIQUIÁTRICA Y CONSUMO DE SPA ══ --}}
                <div class="card card-outline card-warning shadow-sm mb-3">
                    <div class="card-header" style="background-color: #fffbf0;">
                        <h5 class="card-title font-weight-bold mb-0 text-warning" style="color: #b37400 !important;">
                            <i class="fas fa-brain mr-2"></i>2. Dimensión Psiquiátrica y Consumo de Sustancias (SPA)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">¿Presenta alucinaciones (escucha/ve cosas) o ideas delirantes activas? <span class="text-danger">*</span></label>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="alucina_si" name="alucinaciones_delirios" value="1" class="custom-control-input" {{ old('alucinaciones_delirios') == '1' ? 'checked' : '' }} required>
                                        <label class="custom-control-label text-danger font-weight-bold" for="alucina_si">SÍ (Desconexión de la realidad / Brote psicótico)</label>
                                    </div>
                                    <div class="custom-control custom-radio">
                                        <input type="radio" id="alucina_no" name="alucinaciones_delirios" value="0" class="custom-control-input" {{ old('alucinaciones_delirios', '0') == '0' ? 'checked' : '' }} required>
                                        <label class="custom-control-label" for="alucina_no">NO presenta alucinaciones en este momento</label>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="font-weight-bold">Nivel de Riesgo de Agresividad / Ideación Suicida <span class="text-danger">*</span></label>
                                    <select name="riesgo_suicida_agresividad" class="form-control" required>
                                        <option value="0" {{ old('riesgo_suicida_agresividad', '0') == '0' ? 'selected' : '' }}>0 - Ninguno / Tranquilo y colaborador</option>
                                        <option value="1" {{ old('riesgo_suicida_agresividad') == '1' ? 'selected' : '' }}>1 - Leve / Ansiedad o irritabilidad verbal</option>
                                        <option value="2" {{ old('riesgo_suicida_agresividad') == '2' ? 'selected' : '' }}>2 - Moderado / Desesperanza o amenazas verbales</option>
                                        <option value="3" {{ old('riesgo_suicida_agresividad') == '3' ? 'selected' : '' }}>3 - Grave / Inminente (Ideación suicida activa o conducta violenta)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Sustancia Principal de Consumo <span class="text-danger">*</span></label>
                                    <select name="sustancia_principal" class="form-control" required>
                                        <option value="ninguna" {{ old('sustancia_principal') == 'ninguna' ? 'selected' : '' }}>Ninguna / No consume</option>
                                        <option value="bazuco" {{ old('sustancia_principal', 'bazuco') == 'bazuco' ? 'selected' : '' }}>Bazuco / Crack</option>
                                        <option value="marihuana" {{ old('sustancia_principal') == 'marihuana' ? 'selected' : '' }}>Marihuana</option>
                                        <option value="alcohol" {{ old('sustancia_principal') == 'alcohol' ? 'selected' : '' }}>Alcohol</option>
                                        <option value="heroina" {{ old('sustancia_principal') == 'heroina' ? 'selected' : '' }}>Heroína / Opiáceos</option>
                                        <option value="inhalantes" {{ old('sustancia_principal') == 'inhalantes' ? 'selected' : '' }}>Inhalantes (Sacol, pegante)</option>
                                        <option value="otra" {{ old('sustancia_principal') == 'otra' ? 'selected' : '' }}>Otra sustancia</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Frecuencia de Consumo <span class="text-danger">*</span></label>
                                    <select name="frecuencia_consumo" class="form-control" required>
                                        <option value="varias_al_dia" {{ old('frecuencia_consumo', 'varias_al_dia') == 'varias_al_dia' ? 'selected' : '' }}>Varias veces al día (Dependencia alta)</option>
                                        <option value="diario" {{ old('frecuencia_consumo') == 'diario' ? 'selected' : '' }}>Una vez al día</option>
                                        <option value="semanal" {{ old('frecuencia_consumo') == 'semanal' ? 'selected' : '' }}>Ocasional / Semanal</option>
                                        <option value="abstinente" {{ old('frecuencia_consumo') == 'abstinente' ? 'selected' : '' }}>Actualmente abstinente</option>
                                        <option value="ninguna" {{ old('frecuencia_consumo') == 'ninguna' ? 'selected' : '' }}>No aplica</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>¿Crisis de Abstinencia Severa? <span class="text-danger">*</span></label>
                                    <select name="abstinencia_severa" class="form-control" required>
                                        <option value="0" {{ old('abstinencia_severa', '0') == '0' ? 'selected' : '' }}>No / Manejable</option>
                                        <option value="1" {{ old('abstinencia_severa') == '1' ? 'selected' : '' }}>Sí (Convulsiones, temblores agudos)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Antecedente Psiquiátrico / Internamiento <span class="text-danger">*</span></label>
                                    <select name="antecedente_psiquiatrico" class="form-control" required>
                                        <option value="0" {{ old('antecedente_psiquiatrico', '0') == '0' ? 'selected' : '' }}>No / Sin diagnóstico previo</option>
                                        <option value="1" {{ old('antecedente_psiquiatrico') == '1' ? 'selected' : '' }}>Sí, medicado o internado antes</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ 3. DIMENSIÓN PSICOLÓGICA Y EMOCIONAL ══ --}}
                <div class="card card-outline card-info shadow-sm mb-3">
                    <div class="card-header" style="background-color: #f0f9ff;">
                        <h5 class="card-title font-weight-bold mb-0 text-info">
                            <i class="fas fa-comments mr-2"></i>3. Dimensión Psicológica y Motivacional
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Etapa de Motivación al Cambio (Modelo Prochaska) <span class="text-danger">*</span></label>
                                    <select name="etapa_cambio" class="form-control" required>
                                        <option value="1" {{ old('etapa_cambio', '1') == '1' ? 'selected' : '' }}>1. Precontemplación (No desea salir de calle / rechaza ayuda)</option>
                                        <option value="2" {{ old('etapa_cambio') == '2' ? 'selected' : '' }}>2. Contemplación (Reconoce el problema pero duda)</option>
                                        <option value="3" {{ old('etapa_cambio') == '3' ? 'selected' : '' }}>3. Preparación (Pide ayuda explícita para resocializarse)</option>
                                        <option value="4" {{ old('etapa_cambio') == '4' ? 'selected' : '' }}>4. Acción (Iniciando cambios de hábitos y acogida)</option>
                                        <option value="5" {{ old('etapa_cambio') == '5' ? 'selected' : '' }}>5. Mantenimiento (Consolidando su proceso)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Nivel de Depresión, Duelo o Desesperanza (1 a 5) <span class="text-danger">*</span></label>
                                    <select name="nivel_depresion_duelo" class="form-control" required>
                                        <option value="1" {{ old('nivel_depresion_duelo', '1') == '1' ? 'selected' : '' }}>1 - Bajo / Ánimo estable</option>
                                        <option value="2" {{ old('nivel_depresion_duelo') == '2' ? 'selected' : '' }}>2 - Leve tristeza ocasional</option>
                                        <option value="3" {{ old('nivel_depresion_duelo') == '3' ? 'selected' : '' }}>3 - Moderado / Duelo no resuelto</option>
                                        <option value="4" {{ old('nivel_depresion_duelo') == '4' ? 'selected' : '' }}>4 - Alto / Apatía profunda y aislamiento</option>
                                        <option value="5" {{ old('nivel_depresion_duelo') == '5' ? 'selected' : '' }}>5 - Severo / Llanto frecuente o angustia intensa</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="font-weight-bold">Capacidad de Adherencia a Normas y Convivencia (1 a 5) <span class="text-danger">*</span></label>
                                    <select name="adherencia_normas" class="form-control" required>
                                        <option value="1" {{ old('adherencia_normas') == '1' ? 'selected' : '' }}>1 - Muy baja (Desacata límites o es conflictivo)</option>
                                        <option value="2" {{ old('adherencia_normas') == '2' ? 'selected' : '' }}>2 - Baja (Dificultad para seguir horarios)</option>
                                        <option value="3" {{ old('adherencia_normas', '3') == '3' ? 'selected' : '' }}>3 - Media (Acepta normas con acompañamiento)</option>
                                        <option value="4" {{ old('adherencia_normas') == '4' ? 'selected' : '' }}>4 - Buena (Respeta acuerdos y personal)</option>
                                        <option value="5" {{ old('adherencia_normas') == '5' ? 'selected' : '' }}>5 - Excelente disposición a la convivencia</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ 4. DIMENSIÓN FAMILIAR Y RED SOCIAL ══ --}}
                <div class="card card-outline card-primary shadow-sm mb-3">
                    <div class="card-header" style="background-color: #f0f4ff;">
                        <h5 class="card-title font-weight-bold mb-0 text-primary">
                            <i class="fas fa-users mr-2"></i>4. Dimensión Familiar y Red Social de Apoyo
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Contacto Familiar Actual <span class="text-danger">*</span></label>
                                    <select name="contacto_familiar" class="form-control" required>
                                        <option value="ninguno" {{ old('contacto_familiar', 'ninguno') == 'ninguno' ? 'selected' : '' }}>Ninguno / Desconectado totalmente</option>
                                        <option value="esporadico" {{ old('contacto_familiar') == 'esporadico' ? 'selected' : '' }}>Esporádico (Llamadas / Visitas raras)</option>
                                        <option value="si_frecuente" {{ old('contacto_familiar') == 'si_frecuente' ? 'selected' : '' }}>Frecuente (Sabe dónde viven / contacto)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>¿Desea Revincularse con su Familia? <span class="text-danger">*</span></label>
                                    <select name="deseo_revinculacion" class="form-control" required>
                                        <option value="1" {{ old('deseo_revinculacion', '1') == '1' ? 'selected' : '' }}>Sí, desea reencontrarse / ayuda</option>
                                        <option value="0" {{ old('deseo_revinculacion') == '0' ? 'selected' : '' }}>No, rechaza el contacto familiar</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>¿Salida a Calle por Violencia Familiar? <span class="text-danger">*</span></label>
                                    <select name="violencia_familiar_origen" class="form-control" required>
                                        <option value="0" {{ old('violencia_familiar_origen', '0') == '0' ? 'selected' : '' }}>No / Motivos distintos (consumo, etc.)</option>
                                        <option value="1" {{ old('violencia_familiar_origen') == '1' ? 'selected' : '' }}>Sí (Abuso, violencia o expulsión grave)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>¿Familiares Dispuestos a Apoyar? <span class="text-danger">*</span></label>
                                    <select name="familiares_disponibles" class="form-control" required>
                                        <option value="0" {{ old('familiares_disponibles', '0') == '0' ? 'selected' : '' }}>No conocidos / Rechazo familiar</option>
                                        <option value="1" {{ old('familiares_disponibles') == '1' ? 'selected' : '' }}>Sí, familia identificada con disposición</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ 5. DIMENSIÓN LABORAL Y HABILIDADES (FASE FINAL) ══ --}}
                <div class="card card-outline card-success shadow-sm mb-3">
                    <div class="card-header" style="background-color: #f2fbf4;">
                        <h5 class="card-title font-weight-bold mb-0 text-success">
                            <i class="fas fa-briefcase mr-2"></i>5. Dimensión Laboral y Habilidades (Fase de Inserción Social Final)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Nivel Educativo Alcanzado <span class="text-danger">*</span></label>
                                    <select name="nivel_educativo" class="form-control" required>
                                        <option value="ninguno" {{ old('nivel_educativo') == 'ninguno' ? 'selected' : '' }}>Sin escolaridad</option>
                                        <option value="primaria" {{ old('nivel_educativo', 'primaria') == 'primaria' ? 'selected' : '' }}>Primaria (Completa o Incompleta)</option>
                                        <option value="secundaria" {{ old('nivel_educativo') == 'secundaria' ? 'selected' : '' }}>Bachillerato (Secundaria)</option>
                                        <option value="tecnico" {{ old('nivel_educativo') == 'tecnico' ? 'selected' : '' }}>Técnico / Tecnólogo</option>
                                        <option value="profesional" {{ old('nivel_educativo') == 'profesional' ? 'selected' : '' }}>Profesional / Universitario</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>¿Sabe Leer y Escribir? <span class="text-danger">*</span></label>
                                    <select name="sabe_leer_escribir" class="form-control" required>
                                        <option value="1" {{ old('sabe_leer_escribir', '1') == '1' ? 'selected' : '' }}>Sí sabe leer y escribir</option>
                                        <option value="0" {{ old('sabe_leer_escribir') == '0' ? 'selected' : '' }}>No (Analfabeta)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>¿Disposición para Capacitación / Trabajo? <span class="text-danger">*</span></label>
                                    <select name="disposicion_trabajo" class="form-control" required>
                                        <option value="1" {{ old('disposicion_trabajo', '1') == '1' ? 'selected' : '' }}>Sí, tiene interés en trabajar/aprender</option>
                                        <option value="0" {{ old('disposicion_trabajo') == '0' ? 'selected' : '' }}>No está interesado en trabajar</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Oficios Previos o Habilidades</label>
                                    <input type="text" name="oficios_experiencia" class="form-control" placeholder="Ej: Reciclaje, Construcción, Cocina, Arte" value="{{ old('oficios_experiencia') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ══ OBSERVACIONES Y ACCIÓN ══ --}}
                <div class="card card-outline card-dark shadow-sm mb-4">
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold">Observaciones del Profesional Encuestador</label>
                            <textarea name="observaciones" rows="3" class="form-control" placeholder="Detalles cualitativos adicionales observados durante la entrevista...">{{ old('observaciones') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('habitantes.show', $habitante->id) }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i> Cancelar
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-4 shadow">
                                <i class="fas fa-robot mr-2"></i> Guardar Encuesta y Calcular Ruta con IA
                            </button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </section>
</div>
@endsection

