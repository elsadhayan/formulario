<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Horario;
use App\Models\User;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class InstructorController extends Controller
{
   public function alumnosPorInstructor($usuario_id)
{
    // Buscar al maestro con ese usuario_id
    $maestro = DB::table('maestros')->where('usuario_id', $usuario_id)->first();

    if (!$maestro) {
        return response()->json(['mensaje' => 'Maestro no encontrado'], 404);
    }

    // Buscar taller asociado al maestro
    $taller = DB::table('talleres')->where('maestro_id', $maestro->id)->first();

    if (!$taller) {
        return response()->json(['mensaje' => 'Taller no encontrado'], 404);
    }

    // Obtener alumnos del taller
    $alumnos = DB::table('alumno')
        ->where('taller_id', $taller->id)
        ->select('id', 'apellido_paterno', 'apellido_materno', 'nombres', 'edad')
        ->get();

    return response()->json($alumnos);
}

public function obtenerDatosDelMaestro($usuario_id)
{
    $maestro = DB::table('maestros')
        ->where('usuario_id', $usuario_id)
        ->first();

    if (!$maestro) {
        return response()->json(['error' => 'Maestro no encontrado'], 404);
    }

    $taller = DB::table('talleres')
        ->where('maestro_id', $maestro->id)
        ->first();

    $alumnos = DB::table('alumno')
        ->where('maestro_id', $maestro->id)
        ->get();

    return response()->json([
        'maestro' => $maestro,
        'taller' => $taller,
        'alumnos' => $alumnos
    ]);
}
// app/Http/Controllers/InstructorController.php
public function obtenerDatos($usuario_id)
{
     try {
        // Buscar maestro por usuario_id
        $maestro = DB::table('maestros')->where('usuario_id', $usuario_id)->first();

        if (!$maestro) {
            return response()->json(['error' => 'Maestro no encontrado'], 404);
        }

        // Obtener horarios asociados al maestro
        $horarios = DB::table('horarios')->where('maestro_id', $maestro->id)->get();

        return response()->json([
            'maestro' => $maestro,
            'horarios' => $horarios
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error interno del servidor',
            'message' => $e->getMessage()
        ], 500);
    }



}
public function obtenerAlumnosSeguro($usuario_id)
{
    try {
        // Buscar maestro por usuario_id
        $maestro = DB::table('maestros')->where('usuario_id', $usuario_id)->first();

        if (!$maestro) {
            return response()->json(['error' => 'Maestro no encontrado'], 404);
        }

        // Buscar taller asociado ESPECÍFICAMENTE a este maestro
        $taller = DB::table('talleres')->where('maestro_id', $maestro->id)->first();

        if (!$taller) {
            return response()->json([
                'maestro' => $maestro,
                'taller' => null,
                'alumnos' => []
            ]);
        }

        // Obtener SOLO los alumnos de este taller específico
        $alumnos = DB::table('alumno')
            ->where('taller_id', $taller->id)
            ->select(
                'alumno.id',
                'alumno.apellido_paterno',
                'alumno.apellido_materno',
                'alumno.nombres',
                'alumno.edad',
                'alumno.curp'
            )
            ->get();

        return response()->json([
            'maestro' => $maestro,
            'taller' => $taller,
            'alumnos' => $alumnos,
            'total_alumnos' => $alumnos->count()
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error interno del servidor',
            'message' => $e->getMessage()
        ], 500);
    }
}

// Nuevo método específico para obtener alumnos del instructor
public function obtenerTallerInfo($usuario_id)
{
    try {
        // Buscar maestro por usuario_id
        $maestro = DB::table('maestros')->where('usuario_id', $usuario_id)->first();

        if (!$maestro) {
            return response()->json(['error' => 'Maestro no encontrado'], 404);
        }

        // Buscar taller asociado al maestro
        $taller = DB::table('talleres')->where('maestro_id', $maestro->id)->first();

        if (!$taller) {
            return response()->json(['error' => 'Taller no encontrado'], 404);
        }

        return response()->json([
            'maestro' => $maestro,
            'taller' => $taller,
            'taller_id' => $taller->id
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Error interno del servidor',
            'message' => $e->getMessage()
        ], 500);
    }
}

public function actualizarHorario(Request $request, $taller_id)
{
    $horario = Horario::where('taller_id', $taller_id)->first();

    if (!$horario) {
        return response()->json(['error' => 'Horario no encontrado'], 404);
    }

    $horario->update([
        'grupo' => $request->grupo,
        'hora_inicio' => $request->hora_inicio,
        'hora_fin' => $request->hora_fin,
        // demás campos...
    ]);

    return response()->json(['message' => 'Horario actualizado', 'horario' => $horario]);
}

public function eliminarAlumno($id)
    {
        try {
            // Verificar si el alumno existe
            $alumno = DB::table('alumno')->where('id', $id)->first();

            if (!$alumno) {
                return response()->json([
                    'error' => 'Alumno no encontrado'
                ], 404);
            }

            // Eliminar el alumno
            DB::table('alumno')->where('id', $id)->delete();

            return response()->json([
                'message' => 'Alumno eliminado correctamente',
                'alumno_eliminado' => $alumno
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al eliminar el alumno',
                'message' => $e->getMessage()
            ], 500);
        }
    }

  public function obtenerAlumnoCompleto($id)
{
    try {
        // Obtener todos los datos del alumno con sus relaciones
        $datosCompletos = DB::table('alumno')
            ->leftJoin('tutor', 'alumno.tutor_id', '=', 'tutor.id')
            ->leftJoin('alumno_academico', 'alumno.academico_id', '=', 'alumno_academico.id')
            ->leftJoin('alumno_dato_medico', 'alumno.id', '=', 'alumno_dato_medico.alumno_id')
            ->leftJoin('talleres', 'alumno.taller_id', '=', 'talleres.id')
            ->where('alumno.id', $id)
            ->select(
                // Datos básicos del alumno
                'alumno.id',
                'alumno.apellido_paterno',
                'alumno.apellido_materno',
                'alumno.nombres',
                'alumno.fecha_nacimiento',
                'alumno.edad',
                'alumno.sexo',
                'alumno.numero_telefono',
                'alumno.numero_casa',
                'alumno.taller_cultural',

                // Datos del tutor
                'tutor.apellido_paterno as apellido_paterno_tutor',
                'tutor.apellido_materno as apellido_materno_tutor',
                'tutor.nombres as nombres_tutor',
                'tutor.numero_telefonico',
                'tutor.correo',
                'tutor.domicilio',

                // Datos académicos
                'alumno_academico.estudio_alumno',
                'alumno_academico.grado_estudio',
                'alumno_academico.institucion_educativa',
                'alumno_academico.escuela_nueva',
                'alumno_academico.estado',
                // Datos médicos
                'alumno_dato_medico.alergia',
                'alumno_dato_medico.alergia_descripcion',
                'alumno_dato_medico.tipo_sangre',
                'alumno_dato_medico.tratamiento_medico',
                'alumno_dato_medico.tratamiento_descripcion',
                'alumno_dato_medico.enfermedad_descripcion',
                'alumno_dato_medico.enfermedad_cronica',
                'alumno_dato_medico.tutor_emergencia',
                'alumno_dato_medico.telefono_emergencia',

                // Datos del taller
                'talleres.nombre_taller'
            )
            ->first();

        if (!$datosCompletos) {
            return response()->json(['error' => 'Alumno no encontrado'], 404);
        }

        return response()->json($datosCompletos);

    } catch (\Exception $e) {


        return response()->json([
            'error' => 'Error al obtener datos del alumno',
            'message' => $e->getMessage(),
            'line' => $e->getLine()
        ], 500);
    }
}

public function index()
{
    // Todos los alumnos con sus columnas de asistencia (left join)
    $list = DB::table('alumno')
        ->leftJoin('asistencias_cuatrimestrales', 'alumno.id', '=', 'asistencias_cuatrimestrales.alumno_id')
        ->select(
            'alumno.id',
            'alumno.apellido_paterno',
            'alumno.apellido_materno',
            'alumno.nombres',
            'asistencias_cuatrimestrales.id as asistencia_id',
            'asistencias_cuatrimestrales.mes1',
            'asistencias_cuatrimestrales.mes2',
            'asistencias_cuatrimestrales.mes3',
            'asistencias_cuatrimestrales.mes4'
        )
        ->get();

    return response()->json($list);
}

public function byTaller($taller_id)
{
    $list = DB::table('alumno')
        ->where('alumno.taller_id', $taller_id)
        ->leftJoin('asistencias_cuatrimestrales', 'alumno.id', '=', 'asistencias_cuatrimestrales.alumno_id')
        ->select(
            'alumno.id',
            'alumno.apellido_paterno',
            'alumno.apellido_materno',
            'alumno.nombres',
            'asistencias_cuatrimestrales.id as asistencia_id',
            'asistencias_cuatrimestrales.mes1',
            'asistencias_cuatrimestrales.mes2',
            'asistencias_cuatrimestrales.mes3',
            'asistencias_cuatrimestrales.mes4'
        )
        ->get();

    return response()->json($list);
}

public function toggle(Request $request)
{
    $request->validate([
        'alumno_id' => 'required|integer|exists:alumno,id',
        'mes'       => 'required|integer|in:1,2,3,4',
        'value'     => 'required|boolean'
    ]);

    // Busca o crea un registro de asistencia para ese alumno
    $asistencia = Asistencia::firstOrCreate(
        ['alumno_id' => $request->alumno_id],
        ['mes1' => 0, 'mes2' => 0, 'mes3' => 0, 'mes4' => 0]
    );

    $field = 'mes' . $request->mes;
    $asistencia->$field = $request->value ? 1 : 0;
    $asistencia->save();

    return response()->json($asistencia);
}
public function guardarAsistencias(Request $request)
{
    $asistencias = $request->input(); // array de objetos con alumno_id, mes, value

    foreach ($asistencias as $asistenciaData) {
        $asistencia = Asistencia::firstOrCreate(
            ['alumno_id' => $asistenciaData['alumno_id']],
            ['mes1' => 0, 'mes2' => 0, 'mes3' => 0, 'mes4' => 0]
        );

        $field = 'mes' . $asistenciaData['mes'];
        $asistencia->$field = $asistenciaData['value'] ? 1 : 0;
        $asistencia->save();
    }

    return response()->json(['message' => 'Asistencias guardadas correctamente']);
}


}
