<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitante extends Model
{
    protected $table = 'habitantes';
	
    protected $fillable = [
        'tipodocumento_id',
        'ciudad_id',
        'comuna_id',
        'barrio_id',
        'id_location',
        'nombre',
        'apellido',
        'descripcion',
        'numerodocumento',
        'image',
        'estado',
        'registradopor',
        'proceso_aprobado',
        'fecha_aprobacion',
        'observacion_aprobacion',
        'aprobado_por',
    ];
	
    protected $guarded = [
        'estado', 'registradopor',
    ];

    protected $casts = [
        'proceso_aprobado' => 'boolean',
        'fecha_aprobacion' => 'datetime',
    ];
	
    public function tipodocumento()
    {
        return $this->belongsTo('App\Models\Tipodocumento');
    }
	
    public function ciudad()
    {
        return $this->belongsTo('App\Models\Ciudad');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }
	
    public function familiares()
    {
        return $this->hasMany('App\Models\Familiar', 'habitante_id');
    }

    public function comuna()
    {
        return $this->belongsTo(Comuna::class);
    }

    public function barrio()
    {
        return $this->belongsTo(Barrio::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'id_location');
    }

    public function encuestas()
    {
        return $this->hasMany(EncuestaCaracterizacion::class, 'habitante_id');
    }

    public function latestEncuesta()
    {
        return $this->hasOne(EncuestaCaracterizacion::class, 'habitante_id')->latestOfMany();
    }

    public function evoluciones()
    {
        return $this->hasMany(EvolucionRuta::class, 'habitante_id')->latest('fecha_intervencion')->latest('id');
    }

    public function aprobador()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }

    /**
     * Retorna el estado actual de cada una de las 5 rutas según la última evolución registrada.
     * Devuelve array asociativo: ['medica' => '...', 'psiquiatrica' => '...', ...]
     */
    public function getEstadoRutasAttribute()
    {
        $rutas = [
            'medica'       => 'pendiente',
            'psiquiatrica' => 'pendiente',
            'psicologica'  => 'pendiente',
            'familiar'     => 'pendiente',
            'laboral'      => 'pendiente',
        ];

        if ($this->relationLoaded('evoluciones')) {
            $evols = $this->evoluciones;
        } else {
            $evols = $this->evoluciones()->latest('fecha_intervencion')->latest('id')->get();
        }

        $ultimasPorRuta = $evols->groupBy('ruta')->map(function ($items) {
            $first = $items->first();
            return $first->estado_fase ?? $first->estado ?? 'pendiente';
        });

        foreach ($rutas as $key => $default) {
            if (isset($ultimasPorRuta[$key])) {
                $rutas[$key] = $ultimasPorRuta[$key];
            }
        }

        return $rutas;
    }

    /**
     * Cantidad de rutas completadas (0 a 5)
     */
    public function getRutasCompletadasCountAttribute()
    {
        return collect($this->estado_rutas)->filter(fn($estado) => $estado === 'completada')->count();
    }

    /**
     * Porcentaje de avance del proceso (0% a 100%)
     */
    public function getPorcentajeAvanceAttribute()
    {
        return round(($this->rutas_completadas_count / 5) * 100);
    }

    /**
     * Determina si el habitante es considerado un "Egresado Exitoso"
     * (Ya sea porque tiene aprobación formal o porque completó el 100% de las rutas).
     */
    public function getEsEgresadoExitosoAttribute()
    {
        return $this->proceso_aprobado || $this->porcentaje_avance >= 100;
    }
}
