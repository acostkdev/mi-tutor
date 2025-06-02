<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\Controller;

use App\Http\Controllers\GrupoController;
use App\Http\Controllers\TutoradoController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\CicloEscolarController;
use App\Http\Controllers\CitaController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

//RUTA DE LA API DE USUARIOS
Route::apiResource('users', UserController::class);

//RUTA PARA LOGIN
Route::post('/loginUser', [UserController::class, 'login'])->name('users.login');


// Ruta de prueba para verificar que la API funciona
Route::get('/test', function () {
    return response()->json(['message' => 'API funcionando correctamente']);
});

// Ruta de autenticación para iniciar sesión y obtener un token
Route::post('/login', function (Request $request) {
    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['message' => 'Credenciales incorrectas'], 401);
    }

    return response()->json([
        'token' => $user->createToken('mi-tutor-token')->plainTextToken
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
Route::apiResource('grupos', GrupoController::class);

Route::apiResource('tutorados', TutoradoController::class);
Route::get('/grupos/{idGrupo}/tutorados', [TutoradoController::class, 'porGrupo']);

Route::get('/asistencias', [AsistenciaController::class, 'index']);
Route::post('/asistencias', [AsistenciaController::class, 'store']);
Route::get('/asistencias/{idCuentaTutorado}', [AsistenciaController::class, 'showPorTutorado']);
Route::delete('/asistencias/{idCuentaTutorado}/{fecha}', [AsistenciaController::class, 'destroy']);
Route::get('/asistencias-fechas', [AsistenciaController::class, 'fechasUnicas']);
Route::get('/asistencias/grupo/{idGrupo}', [AsistenciaController::class, 'porGrupo']);


Route::apiResource('ciclos-escolares', CicloEscolarController::class);


Route::apiResource('citas', CitaController::class);
Route::get('/citas/tutorado/{id}', [CitaController::class, 'porTutorado']);
Route::get('/citas/grupo/{idGrupo}', [CitaController::class, 'porGrupo']);
