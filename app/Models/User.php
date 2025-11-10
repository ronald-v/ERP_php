<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
//use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use Notifiable;

    protected $table = 'tsusuario';
    protected $primaryKey = 'CORREOELECTRONICO';  // Definimos la PK real
    public $incrementing = false;     // Si no es autoincremental
    protected $keyType = 'string';    // Si la PK no es int (en este caso email es string)

    protected $fillable = [
        'NOMBREUSUARIO',
        'CORREOELECTRONICO',
        'CLAVEACCESO',
        'FECHANACIMIENTO',
        'CARGO',
        'TELEFONOCELULAR',
        'FOTO',
        'ESTADOACTIVO'
    ];

    protected $hidden = [
        'CLAVEACCESO'
    ];
}
