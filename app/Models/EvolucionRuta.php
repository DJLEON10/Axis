<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvolucionRuta extends Model
{
    use HasFactory;

    protected $table = 'evoluciones_rutas';

    protected $fillable = [
        'habitante_id',
        'encuesta_id',
        'user_id',
        'ruta',
        'estado_fase',
        'observaciones',
        'fecha_intervencion',
    ];

    protected $casts = [
        'fecha_intervencion' => 'datetime',
    ];

    public function habitante()
    {
        return $this->belongsTo(Habitante::class, 'habitante_id');
    }

    public function encuesta()
    {
        return $this->belongsTo(EncuestaCaracterizacion::class, 'encuesta_id');
    }

    public function profesional()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getNombreRutaAttribute(): string
    {
        return EncuestaCaracterizacion::RUTAS[$this->ruta] ?? ucfirst($this->ruta);
    }

    public function getEstadoAttribute(): ?string
    {
        return $this->estado_fase;
    }

    public function getIconoRutaAttribute(): string
    {
        return EncuestaCaracterizacion::ICONOS_RUTAS[$this->ruta] ?? 'fas fa-circle';
    }
}
