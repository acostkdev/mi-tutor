<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index()
    {
        return Asistencia::with('tutorado')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'idCuentaTutorado' => 'required|exists:tutorados,idCuentaTutorado',
            'asistencia' => 'required|date',
        ]);

        $existe = Asistencia::where('idCuentaTutorado', $validated['idCuentaTutorado'])
            ->where('asistencia', $validated['asistencia'])
            ->first();

        if ($existe) {
            return response()->json(['message' => 'Asistencia ya registrada'], 409);
        }

        $asistencia = Asistencia::create($validated);
        return response()->json($asistencia, 201);
    }

    public function showPorTutorado($idCuentaTutorado)
    {
        return Asistencia::where('idCuentaTutorado', $idCuentaTutorado)->get();
    }

    public function destroy($idCuentaTutorado, $fecha)
    {
        $deleted = Asistencia::where('idCuentaTutorado', $idCuentaTutorado)
            ->where('asistencia', $fecha)
            ->delete();

        if ($deleted) {
            return response()->json(['message' => 'Asistencia eliminada']);
        }

        return response()->json(['message' => 'Asistencia no encontrada'], 404);
    }
    public function fechasUnicas()
    {
        $fechas = \App\Models\Asistencia::select('asistencia')
            ->distinct()
            ->orderBy('asistencia', 'desc')
            ->pluck('asistencia');

        return response()->json($fechas);
    }
    public function porGrupo($idGrupo)
    {
        return Asistencia::whereHas('tutorado', function ($query) use ($idGrupo) {
            $query->where('idGrupo', $idGrupo);
        })->get();
    }

    public function crearFecha(Request $request)
    {
        $fecha = $request->validate([
            'fecha' => 'required|date|unique:asistencias,asistencia',
        ])['fecha'];

        // Insertar una asistencia dummy con fecha única (para registrar la fecha)
        DB::table('asistencias')->insert([
            'idCuentaTutorado' => -1, // o algún valor que nunca se relacione con un tutorado real
            'asistencia' => $fecha,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Fecha registrada'], 201);
    }


}
