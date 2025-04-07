<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController; // Agregar esta línea}use App\Livewire\MiInformacionE;
use App\Livewire\MiInformacionE;
use App\Livewire\MiInformacionEEditar;
use App\Livewire\LoginForm;

Route::get('/', function () {
    return view('welcome');
});

// Para desarrollo sin autenticación:
Route::get('/dashboardE', function () {
    return view('dashboard-inicio-estudiante');
})->name('dashboardE'); // Quita el middleware auth para pruebas

Route::get('/mi-informacionE', function () {
    return view('dashboard-mi-informacionE');
})->name('mi-informacionE'); // Quita el middleware auth para pruebas

Route::get('/mi-informacionEe', function () {
    return view('dashboard-mi-informacionE-editar');
})->name('mi-informacionEe');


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
Route::get('/login-custom', LoginForm::class)->name('login.custom');

Route::get('/dashboard-prueba', function () {
    return view('dashboard-prueba');
})->name('dashboard.prueba');
