<?php

namespace App\Http\Controllers;

use App\Models\Vida;
use App\Models\Tutorado; // Necesario para la validación 'exists'
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException; // Para capturar errores de validación

class VidaController extends Controller
{
    /**
     * Muestra la línea de vida de un tutorado específico.
     * Devuelve el objeto Vida si existe, o null con un estado 200 OK si no se encuentra.
     *
     * @param string $idCuentaTutorado El idCuentaTutorado del tutorado.
     * @return \Illuminate\Http\JsonResponse
     */
    public function porTutorado($idCuentaTutorado)
    {
        // Busca la línea de vida por idCuentaTutorado.
        $vida = Vida::where('idCuentaTutorado', $idCuentaTutorado)->first();

        // Siempre devuelve una respuesta JSON.
        // Si $vida es null, se devolverá null dentro del JSON, lo cual React puede manejar.
        return response()->json($vida, 200);
    }

    /**
     * Crea una nueva línea de vida.
     * Este es el método 'store' que tenías originalmente.
     * Se recomienda usar 'upsert' en su lugar (ver más abajo) para simplificar el frontend.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'hitoUno' => 'nullable|string|max:1000', // Hacemos nullable para flexibilidad
                'fechaHitoUno' => 'nullable|date',
                'hitoDos' => 'nullable|string|max:1000',
                'fechaHitoDos' => 'nullable|date',
                'hitoTres' => 'nullable|string|max:1000',
                'fechaHitoTres' => 'nullable|date',
                'hitoCuatro' => 'nullable|string|max:1000',
                'fechaHitoCuatro' => 'nullable|date',
                'hitoCinco' => 'nullable|string|max:1000',
                'fechaHitoCinco' => 'nullable|date',
                'idCuentaTutorado' => 'required|string|exists:tutorados,idCuentaTutorado',
            ]);

            $vida = Vida::create($validated);
            return response()->json($vida, 201); // 201 Created
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Los datos proporcionados no son válidos para crear.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear la línea de vida.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Actualiza un registro existente de línea de vida.
     * Este es el método 'update' que tenías originalmente.
     * Se recomienda usar 'upsert' en su lugar (ver más abajo) para simplificar el frontend.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id El ID primario del registro de Vida (no idCuentaTutorado).
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $vida = Vida::findOrFail($id); // Busca por la PK de la tabla 'vidas'

            $validated = $request->validate([
                'hitoUno' => 'nullable|string|max:1000',
                'fechaHitoUno' => 'nullable|date',
                'hitoDos' => 'nullable|string|max:1000',
                'fechaHitoDos' => 'nullable|date',
                'hitoTres' => 'nullable|string|max:1000',
                'fechaHitoTres' => 'nullable|date',
                'hitoCuatro' => 'nullable|string|max:1000',
                'fechaHitoCuatro' => 'nullable|date',
                'hitoCinco' => 'nullable|string|max:1000',
                'fechaHitoCinco' => 'nullable|date',
                // 'idCuentaTutorado' no debe ser 'required' aquí, pero puede ser 'sometimes|string' si se permite actualizarlo.
                // Generalmente, idCuentaTutorado no se actualiza a través de este endpoint.
            ]);

            $vida->update($validated);
            return response()->json($vida, 200);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Los datos proporcionados no son válidos para actualizar.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar la línea de vida.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Unifica la lógica de crear y actualizar una línea de vida para un tutorado.
     * Este es el método recomendado para usar desde React.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upsert(Request $request)
    {
        try {
            $validated = $request->validate([
                'idCuentaTutorado' => 'required|integer|exists:tutorados,idCuentaTutorado', // CAMBIADO a 'integer'
                'hitoUno' => 'nullable|string|max:1000',
                'fechaHitoUno' => 'nullable|date',
                'hitoDos' => 'nullable|string|max:1000',
                'fechaHitoDos' => 'nullable|date',
                'hitoTres' => 'nullable|string|max:1000',
                'fechaHitoTres' => 'nullable|date',
                'hitoCuatro' => 'nullable|string|max:1000',
                'fechaHitoCuatro' => 'nullable|date',
                'hitoCinco' => 'nullable|string|max:1000',
                'fechaHitoCinco' => 'nullable|date',
            ]);

            $idCuentaTutorado = $validated['idCuentaTutorado'];

            // Intenta encontrar una línea de vida existente para este tutorado.
            $vida = Vida::where('idCuentaTutorado', $idCuentaTutorado)->first();

            if ($vida) {
                // Si existe, actualiza el registro.
                $vida->update($validated);
                return response()->json($vida, 200); // 200 OK para una actualización exitosa
            } else {
                // Si no existe, crea un nuevo registro.
                $vida = Vida::create($validated);
                return response()->json($vida, 201); // 201 Created para una creación exitosa
            }

        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Los datos proporcionados no son válidos.',
                'errors' => $e->errors(),
            ], 422); // HTTP 422 Unprocessable Entity
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error interno del servidor al procesar la solicitud.',
                'error' => $e->getMessage(),
            ], 500); // HTTP 500 Internal Server Error
        }
    }

    // --- Otros métodos que puedes tener ---

    /**
     * Muestra todos los registros de línea de vida.
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function index()
    {
        return Vida::with('tutorado')->get();
    }

    /**
     * Muestra un registro por ID.
     * @param int $id El ID primario del registro de Vida.
     * @return \App\Models\Vida
     */
    public function show($id)
    {
        return Vida::with('tutorado')->findOrFail($id);
    }

    /**
     * Eliminar un registro.
     * @param int $id El ID primario del registro de Vida a eliminar.
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $vida = Vida::findOrFail($id);
        $vida->delete(); // Usar delete() en el modelo para un manejo más robusto de eventos.
        return response()->json(['message' => 'Línea de vida eliminada correctamente.'], 200);
    }
}
