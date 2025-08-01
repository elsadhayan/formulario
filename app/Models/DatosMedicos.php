<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DatosMedicos extends Model
{ protected $table = 'alumno_dato_medico';
    protected $fillable = [
    'alumno_id',
    'alergia',
    'alergia_descripcion',
    'tipo_sangre',
    'tratamiento_medico',
    'tratamiento_descripcion',
    'enfermedad_cronica',
    'tutor_emergencia',
    'telefono_emergencia',
     'enfermedad_descripcion',
];

}
