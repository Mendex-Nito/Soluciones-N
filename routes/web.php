<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

// Solo visitantes (si ya iniciaste sesion te manda al inicio)
Route::middleware('guest')->group(function () {
    Route::get('/acceso', [AuthController::class, 'mostrar'])->name('acceso');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login');
    Route::post('/registro', [AuthController::class, 'registrar'])->middleware('throttle:10,1')->name('registro');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
