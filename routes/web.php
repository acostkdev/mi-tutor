<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Livewire\MiInformacionE;
use App\Livewire\MiInformacionEEditar;
use App\Livewire\LoginForm;
use App\Http\Middleware\RemoveUserIdFromSession;
use App\Livewire\ExamenvPreguntas;
use App\Livewire\ExamenvResultados;
use App\Models\ExamenVocacional;
use App\Models\Tutorado;

Route::get('/examenv-preguntas', ExamenvPreguntas::class)
    ->middleware('auth')
    ->name('examenv.preguntas');


Route::get('/examenv-resultados', function () {
    $curp = session('curp');
    
    if (!$curp) {
        return view('livewire.error-view')->with('error', 'Sesión no válida');
    }

    $tutorado = Tutorado::where('curp', $curp)->first();
    
    if (!$tutorado) {
        return view('livewire.error-view')->with('error', 'Tutorado no encontrado');
    }

    $fieldKey = $tutorado->idCuentaTutorado ?? $tutorado->idCuenta;
    $examen = ExamenVocacional::where('idCuentaTutorado', $fieldKey)->first();
    
    if (!$examen) {
        return view('livewire.error-view')->with('error', 'Examen no encontrado');
    }

    return view('dashboard-examenv-resultados', compact('examen'));
})->name('examenv.resultados');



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

Route::get('/examenv', function () {
    return view('dashboard-examenv');
})->name('examenv');

Route::get('/examenv-preguntas', function () {
    return view('dashboard-examenv-preguntas');
})->name('examenv.preguntas');


Route::get('/cuaderno-actividades', function () {
    return view('dashboard-cuaderno-actividades');
})->name('cuaderno.actividades');

Route::get('/analisisfodae', function () {
    return view('dashboard-analisis-foda');
})->name('analisisfodae');

Route::get('/comprensionlectorae', function () {
    return view('dashboard-comprension-lectora');
})->name('comprensionlectorae');

Route::get('/lineavida', function () {
    return view('dashboard-lineavida');
})->name('lineavida');

Route::get('/citas-tutorados', function () {
    return view('dashboard-citas-tutorados');
})->name('citas.tutorados');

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


//RUTA PARA VER LA LISTA DE TUTORES Y TUTORADOS
Route::view('lista-tutores-tutorados','lista-tutorados-tutores')->name('lista-tutores-tutorados');

Route::get('/test', function () {
    return 'Hola desde Livewire';
});


Route::get('/test', function () {
    return 'Hola desde Livewire';
});


Route::get('/test-component', function () {
    return view('test-component-view');
});

Route::prefix('/tutor')->name('tutor.')->group(function () {

    Route::get('/', function () {
        return view('tutor-index');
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
