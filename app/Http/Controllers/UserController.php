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
        $users = User::all();
        return view('example-apicrud', compact('users'));
        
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
    
        $user = User::create([
            'curp' => $request->curp,
            'contrasena' => Hash::make($request->contrasena),
            'rol' => $request->rol,
        ]);
    
        return response()->json([
            'message' => 'Usuario creado exitosamente',
            'curp' => $user->curp, // Devolvemos `curp` en lugar de `id`
        ]);
    }




    /**
     * Muestra un usuario específico.
     */
    public function show(string $curp)
    {
        $user = User::where('curp',$curp)->firstOrFail();
        return view('edit', compact('user'));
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
     * Actualiza un usuario. (TODAVIA NO ESTA TERMINADO)
     */
    public function update(Request $request, string $curp)
    {

        $validated = $request->validate([
            'contrasena' => 'required|min:8',
            'rol' => 'required|max:1',
        ]);

        $user = User::where('curp',$curp)->firstOrFail();

        

        $validated['contrasena'] = Hash::make($validated['contrasena']);

        

        $user->contrasena = $validated['contrasena'];
        $user->rol = $validated['rol'];

        

        return redirect()->route('personas.index');
    }

    
    public function destroy(string $curp)
    {
        $user = User::where('curp', $curp)->firstOrFail();
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Usuario eliminado correctamente.');
    }

}
