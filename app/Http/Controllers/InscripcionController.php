<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use App\Models\AlumnoAcademico;
use App\Models\DatosMedicos;
use App\Models\Tutor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;



class InscripcionController extends Controller
{
    public function store(Request $request)
{
    Log::info('📥 Datos recibidos:', $request->all());
    DB::beginTransaction();

    try {
        $usuario_id = Auth::user()->id; // 👈 solo una vez

        // 1. Crear tutor
        $tutor = Tutor::create([
            'apellido_paterno'  => $request->input('apellido_paterno_tutor'),
            'apellido_materno'  => $request->input('apellido_materno_tutor'),
            'nombres'           => $request->input('nombres_tutor'),
            'numero_telefonico' => $request->input('numero_telefonico'),
            'correo'            => $request->input('correo'),
            'domicilio'         => $request->input('domicilio'),
            'usuario_id'        => $usuario_id,
        ]);

        // 2. Crear datos académicos
        $academico = AlumnoAcademico::create([
            'estudio_alumno'        => $request->input('estudio_alumno'),
            'grado_estudio'         => $request->input('grado_estudio'),
            'institucion_educativa' => $request->input('institucion_educativa'),
            'escuela_nueva'         => $request->input('escuela_nueva'),
            'estado'                => $request->input('estado'),
        ]);
      Log::info('🧾 taller_id recibido:', ['taller_id' => $request->input('taller_id')]);

        // 3. Crear alumno con tutor y académico
        $alumno = Alumno::create([
            'apellido_paterno' => $request->input('apellido_paterno'),
            'apellido_materno' => $request->input('apellido_materno'),
            'nombres'          => $request->input('nombres'),
            'fecha_nacimiento' => $request->input('fecha_nacimiento'),
            'edad'             => $request->input('edad'),
            'sexo'             => $request->input('sexo'),
            'numero_telefono'  => $request->input('numero_telefono'),
            'numero_casa'      => $request->input('numero_casa'),
            'taller_cultural'  => $request->input('taller_cultural'),
            'usuario_id'       => $usuario_id,
            'tutor_id'         => $tutor->id,
            'academico_id'     => $academico->id,
            'taller_id'        => $request->input('taller_id'), // 👈 Aquí corriges
        ]);

        // 4. Crear datos médicos
      // 4. Crear datos médicos
DatosMedicos::create([
    'alumno_id'               => $alumno->id,
    'alergia'                 => $request->input('alergia'), // texto: "Si" o "No"
    'alergia_descripcion'     => $request->input('alergia_descripcion'),
    'tipo_sangre'             => $request->input('tipo_sangre'),
    'tratamiento_medico'      => $request->input('tratamiento_medico') === 'Si', // 🔥 convierte a boolean
    'tratamiento_descripcion' => $request->input('tratamiento_descripcion'),
    'enfermedad_cronica'      => $request->input('enfermedad_cronica'), // texto: "Si" o "No"
    'enfermedad_descripcion'  => $request->input('enfermedad_descripcion'),
    'tutor_emergencia'        => $request->input('tutor_emergencia'),
    'telefono_emergencia'     => $request->input('telefono_emergencia'),
]);


        // 5. Crear inscripción
        DB::table('inscripcion_reinscripcion')->insert([
            'tipo_pago'         => 'inscripción',
            'periodo'           => 'Agosto-Diciembre',
            'fecha_inscripcion' => now(),
            'estado'            => 'pendiente',
            'alumno_id'         => $alumno->id,
            'taller_id'         => $alumno->taller_id,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        DB::commit();

        return response()->json(['mensaje' => '✅ Inscripción registrada con éxito'], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('❌ Error al registrar inscripción:', ['error' => $e->getMessage()]);
        return response()->json([
            'mensaje' => '❌ Error al registrar la inscripción',
            'error'   => $e->getMessage()
        ], 500);
    }
}
public function listarPendientes()
{
    $inscripciones = DB::table('inscripcion_reinscripcion')
        ->join('alumno', 'inscripcion_reinscripcion.alumno_id', '=', 'alumno.id')
        ->join('talleres', 'inscripcion_reinscripcion.taller_id', '=', 'talleres.id')
        ->where('inscripcion_reinscripcion.estado', 'pendiente')
        ->select(
            'inscripcion_reinscripcion.id',
            'alumno.nombres',
            'alumno.apellido_paterno',
            'alumno.apellido_materno',
            'talleres.nombre_taller',
            'inscripcion_reinscripcion.fecha_inscripcion',
            'inscripcion_reinscripcion.alumno_id',
            'inscripcion_reinscripcion.estado'
        )
        ->get();

    return response()->json($inscripciones);
}


public function aceptarInscripcion($id)
{
    DB::table('inscripcion_reinscripcion')
        ->where('id', $id)
        ->update(['estado' => 'aceptada']);

    return response()->json(['mensaje' => 'Inscripción aceptada']);
}


public function rechazarInscripcion($id)
{
    DB::table('inscripcion_reinscripcion')->where('id', $id)->delete();

    return response()->json(['mensaje' => 'Inscripción rechazada y eliminada']);
}





}
