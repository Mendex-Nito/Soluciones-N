<?php

use App\Http\Controllers\Admin\ServicioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PerfilController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InicioController::class, 'mostrar'])->name('inicio');

// Solo visitantes (si ya iniciaste sesion te manda al inicio)
Route::middleware('guest')->group(function () {
    Route::get('/acceso', [AuthController::class, 'mostrar'])->name('acceso');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login');
    Route::post('/registro', [AuthController::class, 'registrar'])->middleware('throttle:10,1')->name('registro');
});

// Solo usuarios con sesion iniciada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // CRUD del usuario: Create = /registro, Read/Update/Delete = perfil
    Route::get('/perfil', [PerfilController::class, 'mostrar'])->name('perfil');
    Route::put('/perfil', [PerfilController::class, 'actualizar'])->name('perfil.actualizar');
    Route::put('/perfil/password', [PerfilController::class, 'cambiarPassword'])->middleware('throttle:6,1')->name('perfil.password');
    Route::delete('/perfil', [PerfilController::class, 'eliminar'])->middleware('throttle:6,1')->name('perfil.eliminar');
});

// Panel de administracion: solo usuarios con rol "administrador"
Route::middleware(['auth', 'rol:administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.servicios.index'))->name('panel');

    Route::resource('servicios', ServicioController::class)
        ->except('show')
        ->parameters(['servicios' => 'servicio']);
});
