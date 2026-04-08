<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Events\ModelsPruned;

class slider extends Model
{
    use HasFactory;
    protected $table = 'sliders';

    protected $fillable = [
        'titulo','descripcion','imagen','nombre_boton','link_boton','estado','registradopor',
    ];

    protected $guarded = [
        'id','estado','registradopor',
    ];

   

    
}


