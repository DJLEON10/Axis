<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Location extends Model
{
    protected $fillable = [
        'user_id',
        'device_token',
        'latitude',
        'longitude',
        'accuracy',
        'speed',
        'heading',
        'device_name',
        'user_agent',
        'address',
        'is_active',
    ];

    protected $casts = [
        'latitude' => 'float',
        'longitude' => 'float',
        'accuracy' => 'float',
        'speed' => 'float',
        'heading' => 'float',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación: Una ubicación pertenece a un usuario
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación: Una ubicación puede estar vinculada a varios habitantes
     */
    public function habitantes(): HasMany
    {
        return $this->hasMany(Habitante::class, 'id_location');
    }

    /**
     * Scope: Obtener solo ubicaciones activas
     */
    public function scopeActive($query)
    {
        return $query
            ->where('is_active', true)
            ->recent(2);
    }

    /**
     * Scope: Obtener ubicaciones recientes (últimos X minutos)
     */
    public function scopeRecent($query, $minutes = 5)
    {
        return $query->where('updated_at', '>=', now()->subMinutes($minutes));
    }

    /**
     * Obtener la última ubicación de un usuario
     */
    public static function getLatestForUser($userId)
    {
        return self::where('user_id', $userId)
            ->where('is_active', true)
            ->latest('updated_at')
            ->first();
    }

    /**
     * Obtener todas las ubicaciones activas para mostrar en mapa
     */
    public static function getAllActive()
    {
        return self::active()
            ->with('user:id,name,email')
            ->whereNotNull('user_id')
            ->latest('updated_at')
            ->get();
    }
}
