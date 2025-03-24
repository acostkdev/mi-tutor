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
