<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Barrio extends Model
{
    protected $table = 'barrios';

    protected $fillable = [
        'nombre',
        'comuna_id',
        'geojson_path',
        'estado',
        'registradopor',
    ];

    protected $guarded = [
        'estado', 'registradopor',
    ];

    public function comuna()
    {
        return $this->belongsTo(Comuna::class);
    }

    public function habitantes()
    {
        return $this->hasMany(Habitante::class);
    }

    // Genera el path del geojson automaticamente basado en el nombre
    public static function generarGeoJsonPath(string $nombre): string
    {
        $slug = Str::slug($nombre, '_');
        return "geojson/barrios/{$slug}.json";
    }

    // Verifica si el archivo geojson existe
    public function tieneGeoJson(): bool
    {
        return $this->geojson_path && file_exists(public_path($this->geojson_path));
    }
}