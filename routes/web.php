<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inicio');
})->name('inicio');

Route::get('/acceso', function () {
    return view('acceso');
})->name('acceso');
