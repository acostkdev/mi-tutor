<?php

namespace App\Http\Controllers;

use App\Models\Foda;
use Illuminate\Http\Request;

class FodaController extends Controller
{
    // Mostrar todos los registros FODA
    public function index()
    {
        return Foda::with('tutorado')->get();
    }

    // Crear un nuevo registro FODA
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fortaleza' => 'required|string',
            'debilidad' => 'required|string',
            'oportunidad' => 'required|string',
            'amenazas' => 'required|string',
            'idCuentaTutorado' => 'required|exists:tutorados,idCuentaTutorado',
        ]);

        $foda = Foda::create($validated);
        return response()->json($foda, 201);
    }

    // Obtener un FODA por ID
    public function show($id)
    {
        $foda = Foda::with('tutorado')->findOrFail($id);
        return response()->json($foda);
    }

    // Obtener el FODA de un tutorado
    public function porTutorado($idCuentaTutorado)
    {
        return Foda::where('idCuentaTutorado', $idCuentaTutorado)->first();
    }

    // Actualizar FODA
    public function update(Request $request, $id)
    {
        $foda = Foda::findOrFail($id);

        $validated = $request->validate([
            'fortaleza' => 'sometimes|string',
            'debilidad' => 'sometimes|string',
            'oportunidad' => 'sometimes|string',
            'amenazas' => 'sometimes|string',
        ]);

        $foda->update($validated);
        return response()->json($foda);
    }

    // Eliminar FODA
    public function destroy($id)
    {
        Foda::destroy($id);
        return response()->json(['message' => 'FODA eliminado']);
    }
}

