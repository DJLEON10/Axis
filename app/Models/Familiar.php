<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Familiar extends Model
{
    protected $table = 'familiares';
	
	protected $fillable = [
        'habitante_id','nombre','parentezco','celular','direccion','estado','registradopor',
    ];
	
	protected $guarded = [
        'estado','registradopor',
    ];

   

    public function ciudads()
    {
        return $this->hasMany('App\Models\Ciudad', 'departamento_id');
    }

    public function habitante()
{
    return $this->belongsTo(Habitante::class);
}
}
