<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TallerController extends Controller
{
    public function alumnosPorTaller ($id)
    {
        $alumnos = DB::table('alumno')
        ->where('taller_id', $id)
        ->select('id','apellido_paterno','apellido_materno','nombres','edad')
        ->get();
        return response ()->json(($alumnos));
    }

    public function index()
    {
        // Selecciona solo los campos necesarios
        $talleres = DB::table('talleres')
            ->select('id', 'nombre_taller')
            ->get();

        return response()->json($talleres);
    }
}
