<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    public function index()
    {
        return Cita::with('tutorado')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fechaCita' => 'required|date',
            'idCuentaTutorado' => 'required|exists:tutorados,idCuentaTutorado',
            'descripcion' => 'nullable|string|max:1000',
            'canalizacion' => 'nullable|string|max:255',
            'resultados' => 'nullable|string|max:255',
        ]);

        $cita = Cita::create($validated);
        return response()->json($cita, 201);
    }

    public function show($id)
    {
        return Cita::with('tutorado')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $cita = Cita::findOrFail($id);

        $validated = $request->validate([
            'fechaCita' => 'sometimes|date',
            'descripcion' => 'nullable|string|max:1000',
            'canalizacion' => 'nullable|string|max:255',
            'resultados' => 'nullable|string|max:255',
        ]);

        $cita->update($validated);
        return response()->json($cita);
    }

    public function destroy($id)
    {
        Cita::destroy($id);
        return response()->json(['message' => 'Cita eliminada']);
    }

    public function porTutorado($id)
    {
        return Cita::where('idCuentaTutorado', $id)->get();
    }

    public function porGrupo($idGrupo)
    {
        return Cita::whereHas('tutorado', function ($query) use ($idGrupo) {
            $query->where('idGrupo', $idGrupo);
        })->get();
    }
}
