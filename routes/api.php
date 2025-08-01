<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\InscripcionController;
Route::get('/ping', function () {
    return response()->json(['message' => 'Conectado con Laravel ✅']);
});

Route::post('/registro', [AuthController::class, 'registrar']);
Route::post('/login', [AuthController::class, 'login']);
//Route::post('/inscripcion', [InscripcionController::class, 'store']);
Route::middleware('auth:sanctum')->post('/inscripcion', [InscripcionController::class, 'store']);




