<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Cliente extends Authenticatable
{
     use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'clientes';
    protected $primaryKey = 'id_cliente';

    protected $fillable = [
        'nombre',
        'apellidos',
        'imagen',
        'correo',
        'contraseña',
        'telefono',
        'direccion',
        'estado'
    ];

    protected $hidden = [
        'contraseña',
    ];

        protected $casts = [
        'contraseña' => 'hashed',
    ];
}
