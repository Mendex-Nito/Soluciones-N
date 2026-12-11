<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ServicioApiController;
use Illuminate\Support\Facades\Route;

// Todas estas rutas llevan el prefijo /api automaticamente.

// Publica: solo el login (limitado a 5 intentos por minuto)
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:5,1');

// Protegidas: exigen el token en la cabecera  Authorization: Bearer <token>
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    // Lectura: cualquier usuario con token
    Route::apiResource('servicios', ServicioApiController::class)
        ->only(['index', 'show'])
        ->parameters(['servicios' => 'servicio']);

    // Escritura: solo administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::apiResource('servicios', ServicioApiController::class)
            ->only(['store', 'update', 'destroy'])
            ->parameters(['servicios' => 'servicio']);
    });
});
