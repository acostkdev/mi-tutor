<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

// CONTROLLERS
use App\Http\Controllers\UserController;
use App\Http\Controllers\Controller; // Puede que no necesites importar Controller base directamente
use App\Http\Controllers\GrupoController;
use App\Http\Controllers\TutoradoController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\CicloEscolarController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\FodaController;
use App\Http\Controllers\VidaController;
use App\Http\Controllers\ExamenVocacionalController; // Para la funcionalidad existente/compañero
use App\Http\Controllers\ReactExamenController;    // NUEVO: Para la interacción con React
use App\Http\Controllers\LecturaController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\CuadernoActividadesApiController; // Importa el NUEVO controlador



/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// RUTA DE LA API DE USUARIOS
Route::apiResource('users', UserController::class);

// RUTA PARA LOGIN (UserController)
Route::post('/loginUser', [UserController::class, 'login'])->name('users.login');

<<<<<<< HEAD
// RUTA PARA TUTORADO POR CURP (TutoradoController)
// Nota: Esta ruta está fuera de auth:sanctum. Asegúrate de que esto sea intencional.
// Si requiere autenticación, muévela dentro de un grupo Route::middleware('auth:sanctum').
// Además, la sintaxis 'TutoradoController@getPorCurp' es para versiones antiguas de Laravel.
// Para Laravel 8+ se prefiere [TutoradoController::class, 'getPorCurp'].
// Route::get('/tutorados/por-curp/{curp}', 'TutoradoController@getPorCurp');
// Versión actualizada (asumiendo que tienes un método getPorCurp en TutoradoController):
Route::get('/tutorados/por-curp/{curp}', [TutoradoController::class, 'getPorCurp']);
=======
Route::get('/tutorados/{tutoradoId}/actividades', [CuadernoActividadesApiController::class, 'getActividadesPorTutorado']);
>>>>>>> 0528c13756b832b455ea4afae33a599aa498a8f2


// Ruta de prueba
Route::get('/test', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});

<<<<<<< HEAD
// LOGIN PERSONALIZADO (crea token)
=======
Route::middleware('auth:sanctum')->post('/user', [UserController::class, 'updateProfile']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user()->load('tutor');
});

// Ruta de autenticación para iniciar sesión y obtener un token
>>>>>>> 0528c13756b832b455ea4afae33a599aa498a8f2
Route::post('/login', function (Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        throw ValidationException::withMessages([
            'email' => ['Las credenciales no son válidas.'],
        ]);
    }

    return response()->json([
        'token' => $user->createToken('mi-tutor-token')->plainTextToken,
        'user' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'rol' => $user->rol, // Asegúrate que el modelo User tenga 'rol' y 'curp' o los obtenga de alguna manera
            'curp' => $user->curp
        ]
    ]);
});


// RUTAS PROTEGIDAS GENERALES CON SANCTUM
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        // Modificado para cargar la relación tutor.grupo si existe, como en tu ruta de tutores más abajo
        // Asegúrate que tu modelo User tenga la relación 'tutor' y el modelo Tutor la relación 'grupo'
        if ($request->user()->relationLoaded('tutor') && $request->user()->tutor && $request->user()->tutor->relationLoaded('grupo')) {
             return $request->user()->load('tutor.grupo');
        }
        return $request->user();
    });

    // NUEVAS RUTAS PARA REACT USANDO ReactExamenController
    Route::get('/react/user/tutorado-id', [ReactExamenController::class, 'obtenerIdTutoradoAutenticado']);
    Route::post('/react/vocational-exam/submit', [ReactExamenController::class, 'submitExamen']);
    // Ejemplo: Route::get('/react/vocational-exam/tutorado/{idCuentaTutorado}', [ReactExamenController::class, 'obtenerExamenPorTutorado']);


    // RUTAS PARA ExamenVocacionalController (PARA FUNCIONALIDAD EXISTENTE / COMPAÑERO)
    // Estas son las rutas que apuntaban a ExamenVocacionalController.
    // Las que estaban duplicadas fuera de auth:sanctum han sido comentadas o eliminadas.
    // Asegúrate que estas rutas no entren en conflicto con las de /examenes-vocacionales más abajo.
    // Si /examenes-vocacionales (POST) ya cubre el 'store', esta es redundante:
    // Route::post('/vocational-exam/submit', [ExamenVocacionalController::class, 'store']);

    // Esta puede ser útil si la usas en otra parte, de lo contrario, la de /examenes-vocacionales/{idCuentaTutorado} es similar:
    // Route::get('/vocational-exam/tutorado/{idCuentaTutorado}', [ExamenVocacionalController::class, 'porTutorado']);

    // Esta ruta es para que el ExamenVocacionalController original obtenga el id del tutorado.
    // Si ReactExamenController::obtenerIdTutoradoAutenticado hace lo mismo, decide cuál usar o si necesitas ambas.
    Route::get('/user/tutorado-id', [ExamenVocacionalController::class, 'obtenerIdTutoradoAutenticado'])->name('original.tutorado.id');


    // Rutas para Tutores
    Route::apiResource('tutores', TutorController::class)->except(['show']); // apiResource ya crea rutas CRUD. 'show' se maneja abajo.
    Route::get('/tutores/{curp}/grupos', [TutorController::class, 'gruposPorCurp']);
    Route::get('/tutores/curp/{curp}', [TutorController::class, 'porCurp']); // Esta sería la ruta 'show' para Tutor por CURP

});


<<<<<<< HEAD
// Rutas API KuriZd (Asumo que estas pueden o no requerir autenticación individualmente)
// Si todas requieren autenticación, considera moverlas dentro del grupo auth:sanctum de arriba.
=======
// Rutas API KuriZd
>>>>>>> 0528c13756b832b455ea4afae33a599aa498a8f2

//Rutas para grupos
Route::apiResource('grupos', GrupoController::class);

//Rutas para Tutorados
Route::apiResource('tutorados', TutoradoController::class);
Route::get('/grupos/{idGrupo}/tutorados', [TutoradoController::class, 'porGrupo']);

//Rutas para Asistencias
Route::get('/asistencias', [AsistenciaController::class, 'index']);
Route::post('/asistencias', [AsistenciaController::class, 'store']);
Route::get('/asistencias/{idCuentaTutorado}', [AsistenciaController::class, 'showPorTutorado']);
Route::delete('/asistencias/{idCuentaTutorado}/{fecha}', [AsistenciaController::class, 'destroy']);
Route::get('/asistencias-fechas', [AsistenciaController::class, 'fechasUnicas']);
Route::get('/asistencias/grupo/{idGrupo}', [AsistenciaController::class, 'porGrupo']);
Route::post('/asistencias-fechas', [AsistenciaController::class, 'crearFecha']);

//Rutas para Ciclos Escolares
Route::apiResource('ciclos-escolares', CicloEscolarController::class);

//Rutas para Citas
Route::apiResource('citas', CitaController::class);
Route::get('/citas/tutorado/{id}', [CitaController::class, 'porTutorado']);
Route::get('/citas/grupo/{idGrupo}', [CitaController::class, 'porGrupo']);


// Rutas para Actividades

//FODA
Route::get('/foda', [FodaController::class, 'index']);
Route::post('/foda', [FodaController::class, 'store']);
Route::get('/foda/{id}', [FodaController::class, 'show']);
Route::put('/foda/{id}', [FodaController::class, 'update']);
Route::delete('/foda/{id}', [FodaController::class, 'destroy']);
Route::get('/foda/tutorado/{idCuentaTutorado}', [FodaController::class, 'porTutorado']);

// Rutas existentes de Linea de Vida (mantener para tus amigos/admin)
Route::get('/vida', [VidaController::class, 'index']);
Route::post('/vida', [VidaController::class, 'store']);
Route::get('/vida/{id}', [VidaController::class, 'show']);
Route::put('/vida/{id}', [VidaController::class, 'update']);
Route::delete('/vida/{id}', [VidaController::class, 'destroy']);
// **Rutas NUEVAS para tu frontend React (usando '/analisis-fodae')**
// Estas son las rutas que AnalisisFodae.jsx espera.
// Asegúrate de que ambas líneas estén presentes y escritas exactamente así.
Route::get('/analisis-fodae/tutorado/{idCuentaTutorado}', [FodaController::class, 'porTutorado']); // <-- ESTA ES LA RUTA GET QUE ESTÁ FALLANDO
Route::post('/analisis-fodae/upsert', [FodaController::class, 'upsert']); // <-- Y esta es la ruta POST para guardar/actualizar


// **IMPORTANTE:** Esta es la ruta para obtener por tutorado que React está llamando actualmente.
// ASEGÚRATE que esta ruta exista y que el método 'porTutorado' en VidaController
// devuelva `response()->json($vida, 200);` como te indiqué.
Route::get('/vida/tutorado/{idCuentaTutorado}', [VidaController::class, 'porTutorado']); // <-- Esta ya la tienes

// **NUEVAS RUTAS para tu frontend React (usando 'linea-vida' y 'upsert')**
// Esto es para que tu componente LineaVida.jsx pueda usar '/api/linea-vida/...'
// y no interfiera con '/api/vida/...' que tus amigos están usando.
Route::get('/linea-vida/tutorado/{idCuentaTutorado}', [VidaController::class, 'porTutorado']);
Route::post('/linea-vida/upsert', [VidaController::class, 'upsert']);

//Exam Vocacional (Estas son las rutas para ExamenVocacionalController que usa tu compañero)
Route::get('/examenes-vocacionales', [ExamenVocacionalController::class, 'index']);
Route::post('/examenes-vocacionales', [ExamenVocacionalController::class, 'store']); // Este es el que guarda 'respuestas'
Route::get('/examenes-vocacionales/{id}', [ExamenVocacionalController::class, 'show']);
Route::get('/examenes-vocacionales/tutorado/{idCuentaTutorado}', [ExamenVocacionalController::class, 'porTutorado']);
Route::put('/examenes-vocacionales/{id}', [ExamenVocacionalController::class, 'update']);
Route::delete('/examenes-vocacionales/{id}', [ExamenVocacionalController::class, 'destroy']);

//Comprencion lectora
Route::get('/lectura', [LecturaController::class, 'index']);
Route::post('/lectura', [LecturaController::class, 'store']);
Route::get('/lectura/{id}', [LecturaController::class, 'show']);
Route::get('/lectura/tutorado/{idCuentaTutorado}', [LecturaController::class, 'porTutorado']);
Route::put('/lectura/{id}', [LecturaController::class, 'update']);
Route::delete('/lectura/{id}', [LecturaController::class, 'destroy']);