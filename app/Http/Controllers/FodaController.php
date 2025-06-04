<?php

namespace App\Http\Controllers;

use App\Models\Foda;
use App\Models\Tutorado; // Asegúrate de que este modelo esté importado para la validación
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException; // Para manejar errores de validación

class FodaController extends Controller
{
    // Mostrar todos los registros FODA (mantener tal cual)
    public function index()
    {
        return Foda::with('tutorado')->get();
    }

    // Crear un nuevo registro FODA (mantener tal cual para compatibilidad si es necesario)
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'fortaleza' => 'required|string|max:2000', // Agregado max:
                'debilidad' => 'required|string|max:2000',
                'oportunidad' => 'required|string|max:2000',
                'amenazas' => 'required|string|max:2000',
                'idCuentaTutorado' => 'required|integer|exists:tutorados,idCuentaTutorado', // Asegúrate si es integer o string aquí
            ]);

            $foda = Foda::create($validated);
            return response()->json($foda, 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Los datos proporcionados no son válidos para crear.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al crear el FODA.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Obtener un FODA por ID (mantener tal cual)
    public function show($id)
    {
        $foda = Foda::with('tutorado')->findOrFail($id);
        return response()->json($foda);
    }

    /**
     * Obtener el FODA de un tutorado.
     * Importante: Ahora devuelve JSON(null, 200) si no encuentra el registro.
     */
    public function porTutorado($idCuentaTutorado)
    {
        $foda = Foda::where('idCuentaTutorado', $idCuentaTutorado)->first();
        // CLAVE: Siempre devuelve una respuesta JSON explícita, incluso si es null.
        return response()->json($foda, 200);
    }

    // Actualizar FODA (mantener tal cual para compatibilidad si es necesario)
    public function update(Request $request, $id)
    {
        try {
            $foda = Foda::findOrFail($id);

            $validated = $request->validate([
                'fortaleza' => 'sometimes|string|max:2000', // Agregado max:
                'debilidad' => 'sometimes|string|max:2000',
                'oportunidad' => 'sometimes|string|max:2000',
                'amenazas' => 'sometimes|string|max:2000',
                // 'idCuentaTutorado' no debería estar aquí si no se va a actualizar
            ]);

            $foda->update($validated);
            return response()->json($foda);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Los datos proporcionados no son válidos para actualizar.',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al actualizar el FODA.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // Eliminar FODA (mantener tal cual)
    public function destroy($id)
    {
        Foda::destroy($id);
        return response()->json(['message' => 'FODA eliminado']);
    }

    /**
     * Crea o actualiza un análisis FODA para un tutorado.
     * Este método unifica la lógica de 'store' y 'update' para el frontend de React.
     * Se añade para ser usado por el frontend de React sin afectar rutas existentes.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function upsert(Request $request)
    {
        try {
            // Validaciones para el método upsert
            $validated = $request->validate([
                'idCuentaTutorado' => 'required|integer|exists:tutorados,idCuentaTutorado', // Asegúrate si es integer o string aquí
                'fortaleza' => 'nullable|string|max:2000',
                'oportunidad' => 'nullable|string|max:2000',
                'debilidad' => 'nullable|string|max:2000',
                'amenazas' => 'nullable|string|max:2000',
            ]);

            $idCuentaTutorado = $validated['idCuentaTutorado'];

            // Busca si ya existe un registro FODA para este tutorado
            $foda = Foda::where('idCuentaTutorado', $idCuentaTutorado)->first();

            if ($foda) {
                // Si existe, actualiza el registro
                $foda->update($validated);
                return response()->json($foda, 200); // 200 OK para actualización
            } else {
                // Si no existe, crea uno nuevo
                $foda = Foda::create($validated);
                return response()->json($foda, 201); // 201 Created para creación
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
}
