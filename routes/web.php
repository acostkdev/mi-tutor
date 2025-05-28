<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\LoginForm;

Route::get('/', function () {
    return view('welcome');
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

Route::prefix('/tutor')->name('tutor.')->group(function () {
    Route::prefix('/asistencia')->name('asistencia.')->group(function () {
        /*Estas rutas las cambias por las que correspondan con lo del liveware, las use para calar, lo que si dejas
        es los prefix, son para no escribir la ruta completa, por ejm /tutor/asistencia/grupo, sino ir haciendolo
        por niveles, también como ya tenemos inicio de sesión, usa el middleware auth, está sencillo
        solo envuelve las rutas con
        Route::middleware('auth')->group(function () {
            // Rutas protegidas por autenticación
        });
        Lo del spatie no se bien que pedo we, si quieres te ayudo a hacer el back de la parte de tomar asistencia
        para que veas lo de spatie permissions*/
        Route::get('/', function(){
            return view('asistencia-seleccion');
        })->name('index');
        Route::get('/grupo', function(){//en vez de grupo, llevará {grupo} para que sea dinámico, llega por url
            return view('asistencia-index');
        })->name('index');
    });
});
