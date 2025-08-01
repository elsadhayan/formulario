<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    protected $table = 'alumno';

    protected $fillable = [
        'apellido_paterno',
        'apellido_materno',
        'nombres',
        'fecha_nacimiento',
        'edad',
        'sexo',
        'numero_telefono',
        'numero_casa',
        'usuario_id',
        'tutor_id',
        'academico_id',
        'taller_id'
    ];
}

