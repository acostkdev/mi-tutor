<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController; // Agregar esta línea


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
    // Ruta para la vista de inicio del estudiante
    Route::get('/inicio', [EstudianteController::class, 'inicio'])->name('estudiante.inicio');
});

//Ruta para el ejemplo de la tarjeta KEVIN
Route::get('/aviso-examen', function () {
    return view('aviso-examen-example');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/modal', function () {
    return view('components.modal');
});

Route::get('/test', function () {
    return 'Hola desde Livewire';
});


Route::get('/test', function () {
    return 'Hola desde Livewire';
});


Route::get('/test-component', function () {
    return view('test-component-view');
});

//RUTA PARA VER LA LISTA DE TUTORES Y TUTORADOS
Route::view('lista-tutores-tutorados','lista-tutorados-tutores')->name('lista-tutores-tutorados');
