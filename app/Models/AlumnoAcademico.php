<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumnoAcademico extends Model
{
    protected $table = 'alumno_academico';
    protected $fillable = [
    'alumno_id',
    'estudio_alumno',
    'grado_estudio',
    'institucion_educativa',
    'escuela_nueva',
    'estado',

];

}
