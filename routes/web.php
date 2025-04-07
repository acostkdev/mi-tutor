<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::get('/modal', function () {
    return view('components.modal');
});


//RUTA PARA VER LA LISTA DE TUTORES Y TUTORADOS
Route::view('lista-tutores-tutorados','lista-tutorados-tutores')->name('lista-tutores-tutorados');
