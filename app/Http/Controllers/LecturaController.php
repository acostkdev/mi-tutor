<?php

namespace App\Http\Controllers;

use App\Models\Lectura;
use Illuminate\Http\Request;

class LecturaController extends Controller
{
    // Listar todos los registros
    public function index()
    {
        return Lectura::with('tutorado')->get();
    }

    // Crear un nuevo registro
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nivelComprensionLectora' => 'required|string',
            'idCuentaTutorado' => 'required|exists:tutorados,idCuentaTutorado',
        ]);

        $lectura = Lectura::create($validated);
        return response()->json($lectura, 201);
    }

    // Mostrar un registro por ID
    public function show($id)
    {
        return Lectura::with('tutorado')->findOrFail($id);
    }

    // Mostrar el registro de lectura de un tutorado
    public function porTutorado($idCuentaTutorado)
    {
        return Lectura::where('idCuentaTutorado', $idCuentaTutorado)->first();
    }

    // Actualizar un registro
    public function update(Request $request, $id)
    {
        $lectura = Lectura::findOrFail($id);

        $validated = $request->validate([
            'nivelComprensionLectora' => 'sometimes|string',
        ]);

        $lectura->update($validated);
        return response()->json($lectura);
    }

    // Eliminar un registro
    public function destroy($id)
    {
        Lectura::destroy($id);
        return response()->json(['message' => 'Registro de lectura eliminado']);
    }
}

