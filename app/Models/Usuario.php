<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Usuario extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'usuario';

    protected $fillable = ['curp', 'contrasena', 'role'];

    public $timestamps = true; // cámbialo a false si no usas created_at / updated_at

    protected $hidden = [
        'contrasena',
        'remember_token',
    ];
}
