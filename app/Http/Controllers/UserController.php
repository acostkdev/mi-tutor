<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;


class UserController extends Controller
{
    /**
     * Muestra la lista de usuarios.
     */
    public function index()
    {
        return response()->json(User::all());
    }

     /**
     * Crea un nuevo usuario.
     */
    public function store(Request $request)
    {

        $request->validate([
            'curp' => 'required|string|max:18|unique:users,curp',
            'contrasena' => 'required|string|min:8',
            'rol' => 'required',
        ]);

         User::create([
            'curp' => $request->curp,
            'contrasena' => Hash::make($request->contrasena),
            'rol' => $request->rol,
        ]);

        return response()->json('Success');
    }

    /**
     * Muestra un usuario específico.
     */
    public function show(string $curp)
    {
        $user = User::findOrFail($curp);
        return response()->json($user);
    }


    /**
     * Funcion de login
     */
    public function login(Request $request)
    {
        // Validar los datos recibidos
        $validated = $request->validate([
            'curp' => 'required|max:18',
            'contrasena' => 'required|min:8',
        ]);

        // Buscar el usuario por CURP
        $user = User::where('curp', $validated['curp'])->first();

        // Verificar la contraseña
        if (!$user || !Hash::check($validated['contrasena'], $user->contrasena)) {
            return response()->json([
                'message' => 'Credenciales incorrectas'
            ], 401);
        }

        // Generar token de acceso con Sanctum
        //$token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'Inicio de sesion exitoso',
        ]);
    }

    /**
     * Actualiza un usuario.
     */
    public function update(Request $request, string $curp)
    {
        $user = User::findOrFail($curp);

        $request->validate([
            'contrasena' => 'nullable|string|min:8',
            'rol' => 'nullable|char',
        ]);

        if ($request->has('contrasena')) {
            $user->contrasena = Hash::make($request->contrasena);
        }

        if ($request->has('rol')) {
            $user->rol = $request->rol;
        }

        $user->save();

        return response()->json($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $curp)
    {
        $user = User::findOrFail($curp);
        $user->delete();

        return response()->json(['message' => 'Usuario eliminado']);
    }
}
