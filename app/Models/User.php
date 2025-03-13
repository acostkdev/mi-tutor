<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasProfilePhoto, Notifiable, TwoFactorAuthenticatable;

    protected $table = 'users'; // Definimos el nombre de la tabla explícitamente

    protected $primaryKey = 'curp'; // Especificamos que 'curp' es la clave primaria
    public $incrementing = false; // Laravel no debe tratar 'curp' como autoincremental
    protected $keyType = 'string'; // Indicamos que la clave primaria es de tipo string

    public $timestamps = true;

    protected $fillable = [
        'curp',
        'contrasena',
        'rol'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

