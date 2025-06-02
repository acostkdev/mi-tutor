<?php

namespace App\Http\Controllers;

use App\Models\Tutorado;
use Illuminate\Http\Request;

class TutoradoController extends Controller
{
    public function index()
    {
        return Tutorado::with(['grupo', 'user'])->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidoPaterno' => 'required|string|max:255',
            'apellidoMaterno' => 'required|string|max:255',
            'curp' => 'required|string|max:18|exists:users,curp|unique:tutorados,curp',
            'idGrupo' => 'required|exists:grupos,idGrupo',
            'email' => 'nullable|email',
            'telefono' => 'nullable|string',
            // Puedes agregar más validaciones según tu necesidad...
        ]);

        $tutorado = Tutorado::create($validated);
        return response()->json($tutorado, 201);
    }

    public function show($id)
    {
        return Tutorado::with(['grupo', 'user'])->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $tutorado = Tutorado::findOrFail($id);

        $validated = $request->validate([
            'nombres' => 'sometimes|string|max:255',
            'apellidoPaterno' => 'sometimes|string|max:255',
            'apellidoMaterno' => 'sometimes|string|max:255',
            'curp' => 'sometimes|string|max:18|exists:users,curp',
            'idGrupo' => 'sometimes|exists:grupos,idGrupo',
            'email' => 'nullable|email',
            'telefono' => 'nullable|string',
            // Más validaciones si es necesario
        ]);

        $tutorado->update($validated);
        return response()->json($tutorado);
    }

    public function destroy($id)
    {
        Tutorado::destroy($id);
        return response()->json(['message' => 'Tutorado eliminado']);
    }

    public function porGrupo($idGrupo)
    {
        return Tutorado::with(['grupo', 'user'])
            ->where('idGrupo', $idGrupo)
            ->get();
    }

}
