<?php

namespace App\Http\Controllers;

use App\Models\Tutor;
use Illuminate\Http\Request;

class TutorController extends Controller
{
    // Mostrar todos los tutores
    public function index()
    {
        return Tutor::with('grupo')->get();
    }

    // Crear un nuevo tutor
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidoPaterno' => 'required|string|max:100',
            'apellidoMaterno' => 'required|string|max:100',
            'fechaNacimiento' => 'nullable|date',
            'curp' => 'required|string|exists:users,curp',
            'RFC' => 'required|string|max:20',
            'genero' => 'nullable|string',
            'cedulaProfesional' => 'nullable|string',
            'especialidad' => 'nullable|string',
            'titulo' => 'nullable|string',
            'telefono' => 'nullable|string',
            'estadoCivil' => 'nullable|string',
            'email' => 'required|email|unique:tutores,email',
            'municipio' => 'nullable|string',
            'estado' => 'nullable|string',
            'calleYnumero' => 'nullable|string',
            'codigoPostal' => 'nullable|string',
            'fotoPerfil' => 'nullable|string',
        ]);

        $tutor = Tutor::create($request->all());
        return response()->json($tutor, 201);
    }

    // Mostrar un tutor específico
    public function show($id)
    {
        return Tutor::with('grupo')->findOrFail($id);
    }

    // Actualizar un tutor
    public function update(Request $request, $id)
    {
        $tutor = Tutor::findOrFail($id);

        $request->validate([
            'email' => 'sometimes|email|unique:tutores,email,' . $id . ',idCuentaTutor',
            // otras validaciones opcionales
        ]);

        $tutor->update($request->all());
        return response()->json($tutor);
    }

    // Eliminar un tutor
    public function destroy($id)
    {
        Tutor::destroy($id);
        return response()->json(['message' => 'Tutor eliminado']);
    }

    public function gruposPorCurp($curp)
    {
        $tutor = \App\Models\Tutor::where('curp', $curp)->with('grupo')->first();

        if (!$tutor) {
            return response()->json(['error' => 'Tutor no encontrado'], 404);
        }

        return response()->json($tutor->grupo); // Devuelve solo los grupos
    }

    public function porCurp($curp)
    {
        $tutor = Tutor::where('curp', $curp)->first();

        if (!$tutor) {
            return response()->json(['error' => 'Tutor no encontrado'], 404);
        }

        return response()->json($tutor);
    }

}
