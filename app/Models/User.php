<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'device_token',
        'password',
        'rol'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public const ROL_ADMIN = '1';
    public const ROL_OPERADOR = '2';
    public const ROL_CONSULTA = '0';

    public function isAdmin(): bool
    {
        return (string)$this->rol === self::ROL_ADMIN;
    }

    public function isOperador(): bool
    {
        return (string)$this->rol === self::ROL_OPERADOR;
    }

    public function isConsulta(): bool
    {
        return (string)$this->rol === self::ROL_CONSULTA;
    }

    public function getNombreRolAttribute(): string
    {
        return match((string)$this->rol) {
            self::ROL_ADMIN => 'Administrador',
            self::ROL_OPERADOR => 'Operador / Brigadista',
            default => 'Usuario de Consulta',
        };
    }
}
