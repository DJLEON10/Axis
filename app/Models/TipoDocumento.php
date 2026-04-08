<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoDocumento extends Model
{
    protected $table = 'tipodocumentos';
	
	protected $fillable = [
        'nombre','abreviatura','estado','registradopor',
    ];
	
	protected $guarded = [
        'estado','registradopor',
    ];

    public function habitantes()
    {
        return $this->hasMany('App\Models\Habitante', 'tipodocumento_id');
    }

   
}