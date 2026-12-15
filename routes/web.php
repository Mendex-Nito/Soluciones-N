<?php

use App\Http\Controllers\Admin\CotizacionController as AdminCotizacionController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\ServicioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CotizacionController;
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

    // Cotizaciones del cliente
    Route::get('/cotizar', [CotizacionController::class, 'crear'])->name('cotizacion.crear');
    Route::post('/cotizar', [CotizacionController::class, 'guardar'])->middleware('throttle:10,1')->name('cotizacion.guardar');
    Route::get('/mis-cotizaciones', [CotizacionController::class, 'index'])->name('cotizacion.index');
    Route::get('/mis-cotizaciones/{cotizacion}', [CotizacionController::class, 'mostrar'])->name('cotizacion.mostrar');
    Route::get('/mis-cotizaciones/{cotizacion}/pdf', [CotizacionController::class, 'pdf'])->middleware('throttle:20,1')->name('cotizacion.pdf');
    Route::post('/mis-cotizaciones/{cotizacion}/cancelar', [CotizacionController::class, 'cancelar'])->name('cotizacion.cancelar');
});

// Panel de administracion: solo usuarios con rol "administrador"
Route::middleware(['auth', 'rol:administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.servicios.index'))->name('panel');

    Route::resource('servicios', ServicioController::class)
        ->except('show')
        ->parameters(['servicios' => 'servicio']);

    // Cotizaciones recibidas: ver y cambiar estado
    Route::get('cotizaciones', [AdminCotizacionController::class, 'index'])->name('cotizaciones.index');
    Route::get('cotizaciones/{cotizacion}', [AdminCotizacionController::class, 'show'])->name('cotizaciones.show');
    Route::get('cotizaciones/{cotizacion}/pdf', [AdminCotizacionController::class, 'pdf'])->middleware('throttle:20,1')->name('cotizaciones.pdf');
    Route::patch('cotizaciones/{cotizacion}/estado', [AdminCotizacionController::class, 'estado'])->name('cotizaciones.estado');

    // Reporte de cotizaciones (pantalla y PDF)
    Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
    Route::get('reportes/pdf', [ReporteController::class, 'pdf'])->middleware('throttle:10,1')->name('reportes.pdf');
});
