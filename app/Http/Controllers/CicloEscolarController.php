<?php

namespace App\Http\Controllers;

use App\Models\CicloEscolar;
use Illuminate\Http\Request;

class CicloEscolarController extends Controller
{
    public function index()
    {
        return CicloEscolar::with('tutor')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'ciclo' => 'required|string|max:50',
            'year' => 'required|integer',
            'sesiones' => 'required|integer',
            'idCuentaTutor' => 'required|exists:tutores,idCuentaTutor',
        ]);

        $ciclo = CicloEscolar::create($request->all());
        return response()->json($ciclo, 201);
    }

    public function show($id)
    {
        $ciclo = CicloEscolar::with('tutor')->findOrFail($id);
        return response()->json($ciclo);
    }

    public function update(Request $request, $id)
    {
        $ciclo = CicloEscolar::findOrFail($id);

        $request->validate([
            'ciclo' => 'sometimes|string|max:50',
            'year' => 'sometimes|integer',
            'sesiones' => 'sometimes|integer',
            'idCuentaTutor' => 'sometimes|exists:tutores,idCuentaTutor',
        ]);

        $ciclo->update($request->all());
        return response()->json($ciclo);
    }

    public function destroy($id)
    {
        CicloEscolar::destroy($id);
        return response()->json(['message' => 'Ciclo escolar eliminado']);
    }
}
