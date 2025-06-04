<?php

namespace App\Http\Controllers;

use App\Models\Vida;
use Illuminate\Http\Request;

class VidaController extends Controller
{
    // Mostrar todos los registros de línea de vida
    public function index()
    {
        return Vida::with('tutorado')->get();
    }

    // Crear una nueva línea de vida
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hitoUno' => 'required|string',
            'fechaHitoUno' => 'required|date',
            'hitoDos' => 'required|string',
            'fechaHitoDos' => 'required|date',
            'hitoTres' => 'required|string',
            'fechaHitoTres' => 'required|date',
            'hitoCuatro' => 'required|string',
            'fechaHitoCuatro' => 'required|date',
            'hitoCinco' => 'required|string',
            'fechaHitoCinco' => 'required|date',
            'idCuentaTutorado' => 'required|exists:tutorados,idCuentaTutorado',
        ]);

        $vida = Vida::create($validated);
        return response()->json($vida, 201);
    }

    // Mostrar un registro por ID
    public function show($id)
    {
        return Vida::with('tutorado')->findOrFail($id);
    }

    // Mostrar la línea de vida de un tutorado
    public function porTutorado($idCuentaTutorado)
    {
        return Vida::where('idCuentaTutorado', $idCuentaTutorado)->first();
    }

    // Actualizar un registro existente
    public function update(Request $request, $id)
    {
        $vida = Vida::findOrFail($id);

        $validated = $request->validate([
            'hitoUno' => 'sometimes|string',
            'fechaHitoUno' => 'sometimes|date',
            'hitoDos' => 'sometimes|string',
            'fechaHitoDos' => 'sometimes|date',
            'hitoTres' => 'sometimes|string',
            'fechaHitoTres' => 'sometimes|date',
            'hitoCuatro' => 'sometimes|string',
            'fechaHitoCuatro' => 'sometimes|date',
            'hitoCinco' => 'sometimes|string',
            'fechaHitoCinco' => 'sometimes|date',
        ]);

        $vida->update($validated);
        return response()->json($vida);
    }

    // Eliminar un registro
    public function destroy($id)
    {
        Vida::destroy($id);
        return response()->json(['message' => 'Línea de vida eliminada']);
    }
}

