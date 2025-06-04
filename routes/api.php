<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\Controller;

use App\Http\Controllers\GrupoController;
use App\Http\Controllers\TutoradoController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\CicloEscolarController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\FodaController;
use App\Http\Controllers\VidaController;
use App\Http\Controllers\ExamenVocacionalController;
use App\Http\Controllers\LecturaController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\CuadernoActividadesApiController; // Importa el NUEVO controlador

use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

//RUTA DE LA API DE USUARIOS
Route::apiResource('users', UserController::class);

//RUTA PARA LOGIN
//RUTA PARA LOGIN
Route::post('/loginUser', [UserController::class, 'login'])->name('users.login');

Route::get('/tutorados/{tutoradoId}/actividades', [CuadernoActividadesApiController::class, 'getActividadesPorTutorado']);

// Ruta de prueba para verificar que la API funciona
Route::get('/test', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});

Route::middleware('auth:sanctum')->post('/user', [UserController::class, 'updateProfile']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user()->load('tutor');
});

// Ruta de autenticación para iniciar sesión y obtener un token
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
            'rol' => $user->rol,
            'curp' => $user->curp // 👈 asegúrate que este campo existe
        ]
    ]);

});

// Ruta protegida, solo accesible con token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Puedes agregar más rutas protegidas aquí (ejemplo: CRUDs de usuarios, posts, etc.)
});


// Rutas API KuriZd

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

//Exam Vocacional
Route::get('/examenes-vocacionales', [ExamenVocacionalController::class, 'index']);
Route::post('/examenes-vocacionales', [ExamenVocacionalController::class, 'store']);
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

//Rutas para Tutores
Route::apiResource('tutores', TutorController::class);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user()->load('tutor.grupo');
});
Route::get('/tutores/{curp}/grupos', [TutorController::class, 'gruposPorCurp']);
Route::get('/tutores/curp/{curp}', [TutorController::class, 'porCurp']);
