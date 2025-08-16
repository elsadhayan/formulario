<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asistencia extends Model
{
    protected $table = 'asistencias_cuatrimestrales';

    protected $fillable = [
        'alumno_id', 'mes1', 'mes2', 'mes3', 'mes4'
    ];

    public function alumno()
    {
        return $this->belongsTo(Alumno::class, 'alumno_id');
    }
}
