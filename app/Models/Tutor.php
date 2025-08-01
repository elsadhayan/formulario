<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    protected $table = 'tutor';
    protected $fillable = [
    'apellido_paterno',
    'apellido_materno',
    'nombres',
     'numero_telefonico',
     'correo',
     'domicilio',
     'usuario_id',


];

}
