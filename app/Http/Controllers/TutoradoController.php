<?php

namespace App\Http\Controllers;

use App\Models\Tutorado;
use Illuminate\Http\Request;
// Asegúrate de tener todos los 'use' necesarios que ya tenías.
// use App\Models\Foda;
// use App\Models\Vida;
// use App\Models\ExamenVocacional;
// use App\Models\Lectura;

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
            // Agrega aquí otras validaciones si es necesario para la creación
        ]);

        $tutorado = Tutorado::create($validated);
        return response()->json($tutorado, 201);
    }

    public function show($id)
    {
        $tutorado = Tutorado::with(['grupo.tutor', 'user'])->findOrFail($id);

        // Si tienes estos modelos, asegúrate que los 'use' estén al inicio del archivo
        $foda = \App\Models\Foda::where('idCuentaTutorado', $id)->first();
        $vida = \App\Models\Vida::where('idCuentaTutorado', $id)->first();
        $examen = \App\Models\ExamenVocacional::where('idCuentaTutorado', $id)->first();
        $lectura = \App\Models\Lectura::where('idCuentaTutorado', $id)->first();

        // Preparamos los datos para el frontend, incluyendo los detalles para el formulario de necesidades
        $responseData = $tutorado->toArray(); // Empezamos con los datos base del tutorado

        // Mapeamos los campos para el formulario de necesidades especiales de React
        $responseData['tieneDiscapacidad'] = $tutorado->discapacidadFisica ? 'Sí' : 'No';
        $responseData['detalleDiscapacidad'] = $tutorado->discapacidadFisica; // Este es el valor para el textarea

        $responseData['tieneEnfermedad'] = $tutorado->enfemerdad ? 'Sí' : 'No';
        $responseData['detalleEnfermedad'] = $tutorado->enfemerdad; // Este es el valor para el textarea, usando 'enfemerdad' del modelo

        $responseData['tieneCondicionEspecial'] = $tutorado->situacionPsicologica ? 'Sí' : 'No';
        $responseData['detalleCondicionEspecial'] = $tutorado->situacionPsicologica; // Este es el valor para el textarea

        // Añadimos la información del tutor asignado y actividades
        $responseData['tutorAsignado'] = optional($tutorado->grupo->tutor)?->nombres
            ? $tutorado->grupo->tutor->nombres . ' ' . $tutorado->grupo->tutor->apellidoPaterno . ' ' . $tutorado->grupo->tutor->apellidoMaterno
            : 'Sin tutor asignado';

        $responseData['actividades'] = [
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
        ];
        
        return response()->json($responseData);
    }

    public function update(Request $request, $id)
    {
        $tutorado = Tutorado::findOrFail($id);

        $validated = $request->validate([
            'nombres' => 'sometimes|string|max:255',
            'apellidoPaterno' => 'sometimes|string|max:255',
            'apellidoMaterno' => 'sometimes|string|max:255',
            'curp' => 'sometimes|string|max:18|exists:users,curp', // Considera unique con ignore
            'idGrupo' => 'sometimes|exists:grupos,idGrupo',
            'email' => 'nullable|email',
            'telefono' => 'nullable|string',
            // Si necesitas actualizar otros campos TEXTAREA aquí (ej. razonesCarrera), añádelos:
            // 'razonesCarrera' => 'nullable|string',
            // 'canalizacion' => 'nullable|string',
            // 'necesidadEspecial' => 'nullable|string', // El campo específico del modelo
        ]);

        $tutorado->update($validated);
        return response()->json($tutorado);
    }

    // MÉTODO PARA ACTUALIZAR NECESIDADES ESPECIALES
    public function updateNecesidadEspeciales(Request $request, $id)
    {
        $tutorado = Tutorado::findOrFail($id);

        $validated = $request->validate([
            'tieneDiscapacidad' => 'required|in:Sí,No',
            'detalleDiscapacidad' => 'nullable|string',
            'tieneEnfermedad' => 'required|in:Sí,No',
            'detalleEnfermedad' => 'nullable|string', // Este es el que viene del textarea de React
            'tieneCondicionEspecial' => 'required|in:Sí,No',
            'detalleCondicionEspecial' => 'nullable|string',
        ]);

        // Mapear los campos del frontend a los de la base de datos
        // Usamos 'enfemerdad' para la columna de la base de datos
        $updateData = [
            'discapacidadFisica' => $validated['tieneDiscapacidad'] === 'Sí' ? $validated['detalleDiscapacidad'] : null,
            'enfemerdad' => $validated['tieneEnfermedad'] === 'Sí' ? $validated['detalleEnfermedad'] : null, // Guardamos en la columna 'enfemerdad'
            'situacionPsicologica' => $validated['tieneCondicionEspecial'] === 'Sí' ? $validated['detalleCondicionEspecial'] : null,
        ];

        $tutorado->update($updateData);
        
        // Devolvemos el tutorado actualizado con los campos mapeados para el frontend
        // para que React pueda actualizar su estado si es necesario, similar a como lo hace 'show'.
        $responseData = $tutorado->fresh()->toArray(); // fresh() para obtener los datos actualizados
        $responseData['tieneDiscapacidad'] = $tutorado->discapacidadFisica ? 'Sí' : 'No';
        $responseData['detalleDiscapacidad'] = $tutorado->discapacidadFisica;
        $responseData['tieneEnfermedad'] = $tutorado->enfemerdad ? 'Sí' : 'No';
        $responseData['detalleEnfermedad'] = $tutorado->enfemerdad;
        $responseData['tieneCondicionEspecial'] = $tutorado->situacionPsicologica ? 'Sí' : 'No';
        $responseData['detalleCondicionEspecial'] = $tutorado->situacionPsicologica;

        return response()->json([
            'message' => 'Necesidades especiales actualizadas correctamente',
            'data' => $responseData // Enviamos el objeto completo y consistente
        ]);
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