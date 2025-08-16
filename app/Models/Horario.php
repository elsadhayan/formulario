<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    // Nombre de la tabla
    protected $table = 'horarios';
    protected $primaryKey = 'id_horario';
    public $timestamps = true;

    protected $fillable = [
        'maestro_id',      // Cambiado para coincidir con la migración
        'taller_id',       // Cambiado para coincidir con la migración
        'dia_semana',
        'hora_inicio',
        'hora_fin',
        'grupo',
        'salon_id'         // Cambiado para coincidir con la migración
    ];


}
