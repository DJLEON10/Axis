<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habitante extends Model
{
    protected $table = 'habitantes';
	
    protected $fillable = [
        'tipodocumento_id',
        'ciudad_id',
        'comuna_id',   // cambia 'comuna' por 'comuna_id'
        'barrio_id',   // agrega esto
        'id_location',
        'nombre',
        'apellido',
        'descripcion',
        'numerodocumento',
        'image',
        'estado',
        'registradopor'
    ];
	
    protected $guarded = [
        'estado','registradopor',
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

    // Nuevas relaciones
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
}