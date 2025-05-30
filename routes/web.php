<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/test', function () {
    return view('test');
});
Route::prefix('/tutor')->name('tutor.')->group(function () {

    Route::get('/', function () {
        return view('tutor-index');
    })->name('index');

    Route::prefix('/asistencia')->name('asistencia.')->group(function () {
        Route::get('/', function(){
            return view('tutor-asistencia-seleccion');
        })->name('index');
        Route::get('/grupo', function(){//en vez de grupo, llevará {grupo} para que sea dinámico, llega por url
            return view('tutor-asistencia-index');
        })->name('result');
    });

    Route::prefix('/reportes')->name('reportes.')->group(function () {
        Route::get('/', function(){
            return view('tutor-reportes-seleccion');
        })->name('index');
        Route::get('/reporte', function () { //en vez de grupo, llevará {grupo} para que sea dinámico, llega por url
            return view('tutor-reporte-result');
        })->name('result');
    });

    Route::prefix('/tutorados')->name('tutorados.')->group(function () {
        Route::get('/', function () {
            return view('tutor-tutorados-seleccion');
        })->name('index');
        Route::get('/grupo', function () {
            return view('tutor-tutorados-result');
        })->name('result');
        Route::get('/tutorado', function () {
            return view('tutor-tutorado-index');
        })->name('result');
    });

    Route::prefix('/actividades')->name('actividades.')->group(function () {
        Route::get('/', function () {
            return view('tutor-actividades-seleccion');
        })->name('index');
        Route::get('/resultado', function () { //en vez de grupo, llevará {grupo} para que sea dinámico, llega por url
            return view('tutor-actividades');
        })->name('result');
    });
});
