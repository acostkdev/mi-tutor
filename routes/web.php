<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\LoginForm;
use App\Http\Middleware\RemoveUserIdFromSession;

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

// KuriZd rutas
Route::get('/selector', function () {
    return view('tutor-tutoradosadmin-seleccion');
});

Route::get('/home', function () {
    return view('pages.home');
})->name('home');
Route::get('/profile', function () {
    return view('pages.profile');
})->name('profile');
Route::get('/citas', function () {
    return view('pages.citas');
})->name('citas');


Route::prefix('/tutor')->name('tutor.')->group(function () {
    Route::get('/', function () {
        return view('tutor-index');
    })->name('index');
    Route::prefix('/asistencia')->name('asistencia.')->group(function () {
        Route::get('/', function () {
            return view('tutor-asistencia-seleccion');
        })->name('index');
        Route::get('/grupo', function () {
            $grupoId = request('grupo');
            return view('tutor-asistencia-index', compact('grupoId'));
        })->name('index');
    });
    Route::prefix('/reportes')->name('reportes.')->group(function () {
        Route::get('/', function () {
            return view('tutor-reportes-seleccion');
        })->name('index');
    });
    Route::prefix('/tutorados')->name('tutorados.')->group(function () {
        Route::get('/', function () {
            return view('tutor-tutorados-seleccion');
        })->name('index');
    });
    Route::prefix('/actividades')->name('actividades.')->group(function () {
        Route::get('/', function () {
            return view('tutor-actividades-seleccion');
        })->name('index');
    });
});
