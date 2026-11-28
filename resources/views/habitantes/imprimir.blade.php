<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ficha Integral - {{ $habitante->nombre }} {{ $habitante->apellido }} | AXIS</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700&display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Source Sans Pro', 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #222;
            background: #fff;
            margin: 0;
            padding: 24px;
            font-size: 13px;
            line-height: 1.45;
        }
        .no-print-bar {
            background: #0f4c81;
            color: white;
            padding: 12px 24px;
            margin: -24px -24px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-print {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 18px;
            font-size: 14px;
            font-weight: 700;
            border-radius: 6px;
            cursor: pointer;
        }
        .btn-close {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 14px;
            font-size: 13px;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 8px;
        }
        @media print {
            .no-print-bar { display: none !important; }
            body { padding: 0; }
            @page { margin: 1.5cm; size: A4; }
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #0f4c81;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-title h1 {
            margin: 0 0 4px;
            font-size: 20px;
            color: #0f4c81;
            text-transform: uppercase;
        }
        .header-title p {
            margin: 0;
            color: #555;
            font-size: 12px;
        }
        .header-meta {
            text-align: right;
            font-size: 11px;
            color: #666;
        }
        .section-title {
            background: #f0f4f8;
            border-left: 4px solid #0f4c81;
            padding: 6px 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0f4c81;
            margin: 16px 0 10px;
            text-transform: uppercase;
        }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; }
        .grid-photo { display: grid; grid-template-columns: 120px 1fr; gap: 16px; align-items: start; }
        .photo-box {
            width: 120px;
            height: 120px;
            border: 1px solid #ccc;
            border-radius: 8px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafa;
        }
        .photo-box img { width: 100%; height: 100%; object-fit: cover; }
        .field { margin-bottom: 6px; }
        .field-label { font-size: 11px; color: #666; text-transform: uppercase; }
        .field-value { font-weight: 600; color: #111; }
        .alert-box {
            background: #fee2e2;
            border: 1px solid #f87171;
            color: #991b1b;
            padding: 8px 12px;
            border-radius: 6px;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 11.5px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 6px 8px;
            text-align: left;
        }
        .table th { background: #f8fafc; font-weight: 700; color: #333; }
        .timeline-box {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        .timeline-step {
            flex: 1;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 8px;
            text-align: center;
            background: #fafafa;
        }
        .timeline-step.active {
            border-color: #0f4c81;
            background: #f0f7ff;
        }
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 20px;
        }
        .sig-block {
            width: 45%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 6px;
            font-size: 11px;
        }
    </style>
</head>
<body>

    {{-- BARRA SUPERIOR PARA PANTALLA (SE OCULTA AL IMPRIMIR) --}}
    <div class="no-print-bar">
        <div>
            <strong><i class="fas fa-file-pdf mr-2"></i> Vista de Impresión y Ficha Técnica</strong> &nbsp;|&nbsp;
            AXIS Plataforma de Inserción Social
        </div>
        <div>
            <button class="btn-print" onclick="window.print()">
                <i class="fas fa-print mr-1"></i> Imprimir / Guardar como PDF
            </button>
            <button class="btn-close" onclick="window.close()">Cerrar</button>
        </div>
    </div>

    {{-- ENCABEZADO OFICIAL --}}
    <div class="header">
        <div class="header-title">
            <h1>Ficha Técnica de Caracterización y Ruta de Inserción</h1>
            <p>Sistema de Información Territorial y Triaje de Habitantes de Calle</p>
        </div>
        <div class="header-meta">
            <div><strong>Expediente:</strong> #{{ str_pad($habitante->id, 5, '0', STR_PAD_LEFT) }}</div>
            <div><strong>Fecha Emisión:</strong> {{ date('d/m/Y H:i') }}</div>
            <div><strong>Estado:</strong> 
                @if($habitante->proceso_aprobado)
                    <span style="color: #059669; font-weight: bold;">EGRESADO EXITOSO (100%)</span>
                @else
                    {{ $habitante->estado ? 'Activo en Proceso' : 'Inactivo' }}
                @endif
            </div>
        </div>
    </div>

    @if($habitante->proceso_aprobado)
    <div style="border: 2px solid #d97706; background: #fffbeb; border-radius: 8px; padding: 12px 16px; margin-bottom: 16px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <strong style="color: #b45309; font-size: 13px; text-transform: uppercase;">
                    <i class="fas fa-award"></i> Certificación Oficial de Egreso Exitoso y Reinserción Social (100%)
                </strong>
                <p style="margin: 4px 0 0; color: #78350f; font-size: 11px;">
                    Se certifica que el ciudadano ha culminado a cabalidad todas las fases de atención interdisciplinaria (Médica, Psiquiátrica, Psicológica, Familiar y Laboral).
                </p>
            </div>
            <div style="text-align: right; font-size: 11px; color: #92400e; min-width: 180px;">
                <div><strong>Certificado por:</strong> {{ $habitante->aprobador?->name ?? 'Comité Institucional' }}</div>
                <div><strong>Fecha:</strong> {{ optional($habitante->fecha_aprobacion)->format('d/m/Y') }}</div>
            </div>
        </div>
        @if($habitante->observacion_aprobacion)
            <div style="margin-top: 8px; padding-top: 6px; border-top: 1px dashed #fcd34d; font-size: 11px; font-style: italic; color: #451a03;">
                "{{ $habitante->observacion_aprobacion }}"
            </div>
        @endif
    </div>
    @endif

    {{-- DATOS PERSONALES Y FOTO --}}
    <div class="grid-photo">
        <div class="photo-box">
            @if($habitante->image)
                <img src="{{ asset('uploads/habitante/'.$habitante->image) }}" alt="Foto">
            @else
                <i class="fas fa-user fa-3x" style="color: #bbb;"></i>
            @endif
        </div>
        <div>
            <div class="grid-3">
                <div class="field">
                    <div class="field-label">Nombre Completo</div>
                    <div class="field-value">{{ $habitante->nombre }} {{ $habitante->apellido }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Documento de Identidad</div>
                    <div class="field-value">{{ $habitante->tipodocumento?->nombre ?? 'DOC' }}: {{ $habitante->numerodocumento }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Fecha de Registro</div>
                    <div class="field-value">{{ optional($habitante->created_at)->format('d/m/Y') }}</div>
                </div>
            </div>

            <div class="grid-3" style="margin-top: 6px;">
                <div class="field">
                    <div class="field-label">Ciudad / Municipio</div>
                    <div class="field-value">{{ $habitante->ciudad?->nombre ?? 'N/A' }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Comuna / Localidad</div>
                    <div class="field-value">{{ $habitante->comuna?->nombre ?? 'N/A' }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Barrio Frecuente</div>
                    <div class="field-value">{{ $habitante->barrio?->nombre ?? 'N/A' }}</div>
                </div>
            </div>

            @if($habitante->descripcion)
                <div class="field" style="margin-top: 6px;">
                    <div class="field-label">Descripción Inicial / Observaciones</div>
                    <div class="field-value" style="font-weight: normal;">{{ $habitante->descripcion }}</div>
                </div>
            @endif
        </div>
    </div>

    {{-- TRIAGE Y RUTA DE ATENCIÓN IA --}}
    <div class="section-title"><i class="fas fa-brain mr-1"></i> Plan de Inserción Social y Triaje de IA</div>

    @if(!$latestEncuesta)
        <p style="color: #666; font-style: italic;">Este habitante aún no cuenta con una valoración multidimensional registrada.</p>
    @else
        @php
            $p = $latestEncuesta->prediccion_ia;
            $rutas = \App\Models\EncuestaCaracterizacion::RUTAS;
        @endphp

        {{-- ALERTAS CRÍTICAS --}}
        @if(!empty($p['alertas']))
            @foreach($p['alertas'] as $al)
                <div class="alert-box">
                    <strong><i class="fas fa-exclamation-triangle mr-1"></i> ALERTA ({{ strtoupper($al['nivel']) }}): {{ $al['titulo'] }}</strong> — {{ $al['detalle'] }}
                </div>
            @endforeach
        @endif

        <div class="grid-2">
            <div class="field">
                <div class="field-label">1.ª Ruta Sugerida por Modelo de IA</div>
                <div class="field-value" style="color: #0f4c81; font-size: 14px;">
                    {{ $rutas[$latestEncuesta->ruta_sugerida] ?? ucfirst($latestEncuesta->ruta_sugerida) }}
                    ({{ round(($latestEncuesta->confianza_ia ?? 0.85) * 100) }}% urgencia)
                </div>
            </div>
            <div class="field">
                <div class="field-label">Ruta Ratificada por el Profesional</div>
                <div class="field-value" style="color: #166534; font-size: 14px;">
                    {{ $rutas[$latestEncuesta->ruta_decidida] ?? 'Pendiente de definir' }}
                    @if($latestEncuesta->profesionalDecisor)
                        <span style="font-size: 11px; font-weight: normal; color: #555;">(por: {{ $latestEncuesta->profesionalDecisor->name }})</span>
                    @endif
                </div>
            </div>
        </div>

        @if($latestEncuesta->motivo_decision)
            <div class="field" style="margin-top: 4px;">
                <div class="field-label">Justificación Clínica / Social del Profesional</div>
                <div class="field-value" style="font-weight: normal; font-style: italic;">"{{ $latestEncuesta->motivo_decision }}"</div>
            </div>
        @endif

        {{-- LÍNEA DE TIEMPO DE LOS 5 PASOS --}}
        <div style="margin-top: 8px;">
            <div class="field-label" style="margin-bottom: 4px;">Secuencia de Atención Secuencial Sugerida:</div>
            <div class="timeline-box">
                @foreach(($p['orden'] ?? ['medica', 'psiquiatrica', 'psicologica', 'familiar', 'laboral']) as $idx => $rK)
                    @php
                        $prob = round(($p['probabilidades'][$rK] ?? 0) * 100);
                        $esPrimero = ($idx === 0);
                    @endphp
                    <div class="timeline-step {{ $esPrimero ? 'active' : '' }}">
                        <div style="font-size: 10px; font-weight: 700; color: {{ $esPrimero ? '#0f4c81' : '#666' }};">PASO {{ $idx + 1 }}</div>
                        <div style="font-weight: 700; font-size: 11px; margin: 2px 0;">{{ $rutas[$rK] ?? ucfirst($rK) }}</div>
                        <div style="font-size: 10px; color: #666;">{{ $prob }}% urgencia</div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- RED FAMILIAR --}}
    <div class="section-title"><i class="fas fa-users mr-1"></i> Red de Apoyo Familiar Registrada</div>
    @if($habitante->familiares->isEmpty())
        <p style="color: #666; font-style: italic; margin: 4px 0;">No se registran familiares o contactos directos asociados en la base de datos.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre Familiar</th>
                    <th>Parentesco</th>
                    <th>Teléfono / Celular</th>
                    <th>Dirección / Ubicación</th>
                </tr>
            </thead>
            <tbody>
                @foreach($habitante->familiares as $f)
                    <tr>
                        <td><strong>{{ $f->nombre }}</strong></td>
                        <td>{{ $f->parentezco }}</td>
                        <td>{{ $f->celular ?: 'No registra' }}</td>
                        <td>{{ $f->direccion ?: 'No registra' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- BITÁCORA DE INTERVENCIONES Y SEGUIMIENTO --}}
    <div class="section-title"><i class="fas fa-notes-medical mr-1"></i> Bitácora de Intervenciones y Avance de Fases</div>
    @if($evoluciones->isEmpty())
        <p style="color: #666; font-style: italic; margin: 4px 0;">No se han registrado intervenciones posteriores al ingreso inicial.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 110px;">Fecha</th>
                    <th style="width: 140px;">Fase Atendida</th>
                    <th style="width: 100px;">Estado</th>
                    <th>Detalle de la Intervención</th>
                    <th style="width: 130px;">Profesional</th>
                </tr>
            </thead>
            <tbody>
                @foreach($evoluciones as $ev)
                    <tr>
                        <td>{{ $ev->fecha_intervencion->format('d/m/Y H:i') }}</td>
                        <td><strong>{{ $ev->nombre_ruta }}</strong></td>
                        <td>
                            @if($ev->estado_fase === 'completada')
                                [Completada]
                            @elseif($ev->estado_fase === 'en_proceso')
                                [En Progreso]
                            @else
                                [Pendiente]
                            @endif
                        </td>
                        <td>{{ $ev->observaciones }}</td>
                        <td>{{ $ev->profesional?->name ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    {{-- BLOQUE DE FIRMAS --}}
    <div class="signatures">
        <div class="sig-block">
            <div><strong>Firma del Profesional Responsable</strong></div>
            <div>Equipo Interdisciplinario / Trabajo Social / Salud</div>
        </div>
        <div class="sig-block">
            <div><strong>Firma / Huella del Habitante de Calle</strong></div>
            <div>Consentimiento Informado / Recepción</div>
        </div>
    </div>

</body>
</html>
