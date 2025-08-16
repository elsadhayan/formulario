<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HorarioController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\NoticiaController;
use App\Http\Controllers\TallerController;

Route::get('/ping', function () {
    return response()->json(['message' => 'Conectado con Laravel ✅']);
});

Route::post('/registro', [AuthController::class, 'registrar']);
Route::post('/login', [AuthController::class, 'login']);
//Route::post('/inscripcion', [InscripcionController::class, 'store']);

//usuario
Route::put('/usuario/perfil/{id}', [AuthController::class, 'actualizarPerfil']);



Route::prefix('horarios')->group(function(){
    Route::get('/{id_maestro}',[HorarioController::class,'index']);
    Route::post('/', [HorarioController::class, 'store']);
    Route::put('/{id_maestro}', [HorarioController::class, 'update']);
     Route::delete('/{id_maestro}', [HorarioController::class, 'destroy']);

});

//noticias
Route::apiResource('noticias', NoticiaController::class);
 Route::get('/noticias', [NoticiaController::class,'index']);
 Route::post('/noticias', [NoticiaController::class, 'store']);
Route::get('/noticias/{id}', [NoticiaController::class, 'show']);
Route::put('/noticias/{id}', [NoticiaController::class, 'update']);
Route::delete('/noticias/{id}', [NoticiaController::class, 'destroy']);




//ruta de maestro
Route::get('/talleres/{id}/alumnos', [TallerController::class,'alumnosPorTaller']);
Route::get('/talleres', [TallerController::class, 'index']);
Route::get('instructor/alumnos/{usuario_id}', [InstructorController::class, 'alumnosPorInstructor']);

// routes/api.php
Route::get('/instructor/datos/{id}', [InstructorController::class, 'obtenerDatos']);
// Ruta para eliminar alumno
Route::delete('/alumnos/{id}', [InstructorController::class, 'eliminarAlumno']);
Route::get('/alumnos/{id}/completo', [InstructorController::class, 'obtenerAlumnoCompleto']);

Route::middleware('auth:sanctum')->get('/instructor/alumnos-por-instructor/{usuario_id}', [InstructorController::class, 'alumnosPorInstructor']);

//admin
Route::middleware('auth:sanctum')->post('/inscripcion', [InscripcionController::class, 'store']);
Route::middleware('auth:sanctum')->group(function () {

    // LISTAR INSCRIPCIONES PENDIENTES
    Route::get('/inscripciones/pendientes', [InscripcionController::class, 'listarPendientes']);

    // ACEPTAR INSCRIPCIÓN
    Route::put('/inscripciones/aceptar/{id}', [InscripcionController::class, 'aceptarInscripcion']);

    // RECHAZAR INSCRIPCIÓN
    Route::delete('/inscripciones/rechazar/{id}', [InscripcionController::class, 'rechazarInscripcion']);
});


Route::middleware('auth:sanctum')->group(function () {
    // Listar todos los alumnos con su asistencia (join)
    Route::get('/asistencias', [InstructorController::class, 'index']);

    // Obtener un registro de asistencia por id (opcional)
    Route::get('/asistencias/{id}', [InstructorController::class, 'show']);

    // Listar alumnos/asistencias por taller
    Route::get('/asistencias/taller/{taller_id}', [InstructorController::class, 'byTaller']);

    // Crear (opcional)
    Route::post('/asistencias', [InstructorController::class, 'store']);

    // Actualizar un registro completo de asistencia (mes1..mes4)
    Route::put('/asistencias/{id}', [InstructorController::class, 'update']);

    // Endpoint útil: alternar/actualizar un solo mes para un alumno (crea si no existe)
    Route::post('/asistencias/toggle', [InstructorController::class, 'toggle']);
});



