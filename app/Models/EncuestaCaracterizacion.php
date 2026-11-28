<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EncuestaCaracterizacion extends Model
{
    use HasFactory;

    protected $table = 'encuestas_caracterizacion';

    protected $fillable = [
        'habitante_id',
        'user_id',
        'fecha_encuesta',
        'tiempo_en_calle',
        'tiene_cedula_fisica',
        'eps_activa',
        // 1. Médica
        'heridas_graves',
        'dolor_movilidad',
        'sintomas_respiratorios',
        'enfermedades_cronicas',
        'estado_nutricional',
        // 2. Psiquiátrica
        'alucinaciones_delirios',
        'riesgo_suicida_agresividad',
        'sustancia_principal',
        'frecuencia_consumo',
        'abstinencia_severa',
        'antecedente_psiquiatrico',
        // 3. Psicológica
        'etapa_cambio',
        'nivel_depresion_duelo',
        'adherencia_normas',
        // 4. Familiar
        'contacto_familiar',
        'deseo_revinculacion',
        'violencia_familiar_origen',
        'familiares_disponibles',
        // 5. Laboral
        'nivel_educativo',
        'sabe_leer_escribir',
        'oficios_experiencia',
        'disposicion_trabajo',
        // Datos extra y Observaciones
        'observaciones',
        'respuestas_extra',
        // IA
        'ruta_sugerida',
        'confianza_ia',
        'prediccion_ia',
        // Decisión
        'ruta_decidida',
        'motivo_decision',
        'decidida_por',
        'decidida_en',
        'estado',
    ];

    protected $casts = [
        'fecha_encuesta'             => 'datetime',
        'decidida_en'                => 'datetime',
        'tiene_cedula_fisica'        => 'boolean',
        'heridas_graves'             => 'boolean',
        'sintomas_respiratorios'     => 'boolean',
        'alucinaciones_delirios'     => 'boolean',
        'abstinencia_severa'         => 'boolean',
        'antecedente_psiquiatrico'   => 'boolean',
        'deseo_revinculacion'        => 'boolean',
        'violencia_familiar_origen'  => 'boolean',
        'familiares_disponibles'     => 'boolean',
        'sabe_leer_escribir'         => 'boolean',
        'disposicion_trabajo'        => 'boolean',
        'dolor_movilidad'            => 'integer',
        'riesgo_suicida_agresividad' => 'integer',
        'etapa_cambio'               => 'integer',
        'nivel_depresion_duelo'      => 'integer',
        'adherencia_normas'          => 'integer',
        'confianza_ia'               => 'float',
        'respuestas_extra'           => 'array',
        'prediccion_ia'              => 'array',
    ];

    public const RUTAS = [
        'medica'       => 'Atención Médica y Salud Física',
        'psiquiatrica' => 'Atención Psiquiátrica y Adicciones',
        'psicologica'  => 'Atención Psicológica y Emocional',
        'familiar'     => 'Revinculación y Apoyo Familiar',
        'laboral'      => 'Capacitación e Inserción Laboral',
    ];

    public const ICONOS_RUTAS = [
        'medica'       => 'fas fa-heartbeat text-danger',
        'psiquiatrica' => 'fas fa-brain text-warning',
        'psicologica'  => 'fas fa-comments text-info',
        'familiar'     => 'fas fa-users text-primary',
        'laboral'      => 'fas fa-briefcase text-success',
    ];

    public function habitante()
    {
        return $this->belongsTo(Habitante::class, 'habitante_id');
    }

    public function encuestador()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function profesionalDecisor()
    {
        return $this->belongsTo(User::class, 'decidida_por');
    }

    public function getNombreRutaSugeridaAttribute()
    {
        return self::RUTAS[$this->ruta_sugerida] ?? 'Sin calcular';
    }

    public function getNombreRutaDecididaAttribute()
    {
        return self::RUTAS[$this->ruta_decidida] ?? null;
    }
}

