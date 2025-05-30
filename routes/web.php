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


Route::prefix('/tutor')->name('tutor.')->group(function () {

    Route::get('/', function () {
        return view('tutor-index');
    })->name('index');

    Route::get('/edit-info', function () {
        return view('tutor-edit-info');
    })->name('index');

    Route::prefix('/asistencia')->name('asistencia.')->group(function () {
        Route::get('/', function () {
            return view('tutor-asistencia-seleccion');
        })->name('seleccion');
        Route::get('/grupo', function () {
            $grupoId = request('grupo');
            return view('tutor-asistencia-index', compact('grupoId'));
        })->name('index');
    });

    Route::prefix('/reportes')->name('reportes.')->group(function () {
        Route::get('/', function () {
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
            $grupoId = request('grupo');
            return view('tutor-tutorados-result', compact('grupoId'));
        })->name('result');

        Route::prefix('/tutorado')->name('tutorado.')->group(function () {
            Route::get('/', function () {
                return view('tutor-tutorado-index');
            })->name('result');

            Route::get('/necesidad', function () {
                return view('tutor-tutorado-necesidad');
            })->name('necesidad');
        });
    });

    Route::prefix('/actividades')->name('actividades.')->group(function () {
        Route::get('/', function () {
            return view('tutor-actividades-seleccion');
        })->name('index');

        Route::prefix('/banco')->name('banco.')->group(function () {
            Route::get('/', function () {
                return view('tutor-actividades');
            })->name('index');

            Route::prefix('/actividad')->name('actividad.')->group(function () {
                Route::get('/foda', function () {
                    return view('tutor-actividades.foda');
                })->name('foda');
                Route::get('/vocacion', function () {
                    return view('tutor-actividades.vocacion');
                })->name('vocacion');
                Route::get('/comprensionL', function () {
                    return view('tutor-actividades.comprensionL');
                })->name('comprensionL');
                Route::get('/lineaVida', function () {
                    return view('tutor-actividades.lineaVida');
                })->name('lineaVida');
            });

        });

    });
});
