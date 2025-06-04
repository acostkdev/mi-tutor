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
        $tutorado = Tutorado::with(['grupo.tutor', 'user'])->findOrFail($id);

    $foda = \App\Models\Foda::where('idCuentaTutorado', $id)->first();
    $vida = \App\Models\Vida::where('idCuentaTutorado', $id)->first();
    $examen = \App\Models\ExamenVocacional::where('idCuentaTutorado', $id)->first();
    $lectura = \App\Models\Lectura::where('idCuentaTutorado', $id)->first();

    return response()->json([
    ...$tutorado->toArray(),
    'tutorAsignado' => optional($tutorado->grupo->tutor)?->nombres
        ? $tutorado->grupo->tutor->nombres . ' ' . $tutorado->grupo->tutor->apellidoPaterno . ' ' . $tutorado->grupo->tutor->apellidoMaterno
        : 'Sin tutor asignado',
    'actividades' => [
        [
            'nombre' => 'Comprensión Lectora',
            'estado' => $lectura ? 'Completada' : 'Sin comenzar',
            'nivelComprensionLectora' => $lectura?->nivelComprensionLectora,
        ],
        [
            'nombre' => 'FODA',
            'estado' => $foda ? 'Completada' : 'Sin comenzar',
        ],
        [
            'nombre' => 'Línea de Vida',
            'estado' => $vida ? 'Completada' : 'Sin comenzar',
        ],
        [
            'nombre' => 'Examen Vocacional',
            'estado' => $examen ? 'Completada' : 'Sin comenzar',
        ],
    ],
]);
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
