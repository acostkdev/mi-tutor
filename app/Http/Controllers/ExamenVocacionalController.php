<?php

namespace App\Http\Controllers;

use App\Models\ExamenVocacional;
use Illuminate\Http\Request;

class ExamenVocacionalController extends Controller
{
    // Listar todos los registros
    public function index()
    {
        return ExamenVocacional::with('tutorado')->get();
    }

    // Crear un nuevo registro
    public function store(Request $request)
    {
        $validated = $request->validate([
            'areasDeEspecialidad' => 'required|string',
            'carrerasRecomendadas' => 'required|string',
            'recomendaciones' => 'required|string',
            'idCuentaTutorado' => 'required|exists:tutorados,idCuentaTutorado',
        ]);

        $examen = ExamenVocacional::create($validated);
        return response()->json($examen, 201);
    }

    // Obtener un examen por ID
    public function show($id)
    {
        return ExamenVocacional::with('tutorado')->findOrFail($id);
    }

    // Obtener examen de un tutorado
    public function porTutorado($idCuentaTutorado)
    {
        return ExamenVocacional::where('idCuentaTutorado', $idCuentaTutorado)->first();
    }

    // Actualizar un examen
    public function update(Request $request, $id)
    {
        $examen = ExamenVocacional::findOrFail($id);

        $validated = $request->validate([
            'areasDeEspecialidad' => 'sometimes|string',
            'carrerasRecomendadas' => 'sometimes|string',
            'recomendaciones' => 'sometimes|string',
        ]);

        $examen->update($validated);
        return response()->json($examen);
    }

    // Eliminar un examen
    public function destroy($id)
    {
        ExamenVocacional::destroy($id);
        return response()->json(['message' => 'Examen vocacional eliminado']);
    }
}

