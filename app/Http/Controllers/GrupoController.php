<?php

namespace App\Http\Controllers;

use App\Models\Grupo;
use Illuminate\Http\Request;

class GrupoController extends Controller
{
    public function index()
    {
        return Grupo::with('tutor')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'idCuentaTutor' => 'required|exists:tutores,idCuentaTutor',
            'letra' => 'required|string|max:2',
        ]);

        $grupo = Grupo::create($request->all());
        return response()->json($grupo, 201);
    }

    public function show($id)
    {
        $grupo = Grupo::with('tutor')->findOrFail($id);
        return response()->json($grupo);
    }

    public function update(Request $request, $id)
    {
        $grupo = Grupo::findOrFail($id);

        $request->validate([
            'idCuentaTutor' => 'sometimes|exists:tutores,idCuentaTutor',
            'letra' => 'sometimes|string|max:2',
        ]);

        $grupo->update($request->all());
        return response()->json($grupo);
    }

    public function destroy($id)
    {
        Grupo::destroy($id);
        return response()->json(['message' => 'Grupo eliminado']);
    }
}
