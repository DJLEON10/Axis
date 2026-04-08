<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comuna extends Model
{
    protected $fillable = ['nombre', 'numero'];

    public function barrios()
    {
        return $this->hasMany(Barrio::class);
    }

    public function habitantes()
    {
        return $this->hasMany(Habitante::class);
    }
}