<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Familiar extends Model
{
    protected $table = 'familiares';
	
    protected $fillable = [
        'habitante_id',
        'nombre',
        'parentezco',
        'celular',
        'direccion',
        'estado',
        'registradopor',
    ];

    public function habitante()
    {
        return $this->belongsTo(Habitante::class, 'habitante_id');
    }

    public function registrador()
    {
        return $this->belongsTo(User::class, 'registradopor');
    }

    /**
     * Retorna una clase badge de Bootstrap según el parentesco
     */
    public function getBadgeColorAttribute()
    {
        return match (mb_strtolower($this->parentezco ?? '')) {
            'madre', 'mama', 'mamá' => 'badge-danger',
            'padre', 'papa', 'papá' => 'badge-primary',
            'hermano', 'hermana' => 'badge-info',
            'hijo', 'hija' => 'badge-success',
            'primo', 'prima' => 'badge-secondary',
            'tío', 'tía', 'tio', 'tia' => 'badge-warning text-dark',
            'conyuge', 'esposo', 'esposa', 'pareja' => 'badge-purple text-white',
            default => 'badge-light border'
        };
    }
}
