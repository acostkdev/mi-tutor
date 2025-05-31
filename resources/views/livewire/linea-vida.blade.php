<div class="h-full p-6">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Instrucciones -->
        <div class="bg-blue-50 border-l-4 border-blue-400 p-6 rounded-r-lg">
            <h2 class="text-blue-500 font-semibold text-lg mb-4">Instrucciones para realizar la actividad:</h2>
            <p class="text-gray-800 mb-4">
                <strong>Paso 1:</strong> Piensa en eventos clave de tu vida: Identifica de 3 a 5 momentos importantes
                que hayan marcado tu desarrollo personal, académico o emocional. Pueden ser logros, desafíos o
                aprendizajes significativos.
            </p>
            <p class="text-gray-800">
                <strong>Paso 2:</strong> Registra cada evento en la Línea de Vida. Para cada evento, completa los
                siguientes campos:
            <ul class="list-disc list-inside mt-2 space-y-1">
                <li>Año en que ocurrió</li>
                <li>Descripción del hito (Explica en una o dos frases por qué ese evento es importante para ti)</li>
            </ul>
            </p>
        </div>

        <!-- Tabla -->
        <div class="overflow-x-auto">
            <table class="min-w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="px-4 py-2 text-left font-medium">Fecha</th>
                        <th class="px-4 py-2 text-left font-medium">Nombre y descripción del hito</th>
                    </tr>
                </thead>
                <tbody>
                    @for ($i = 1; $i <= 5; $i++)
                        <tr>
                            <!-- Fecha -->
                            <td class="px-4 py-2 border-b">
                                <input type="date" class="w-full rounded border-gray-300 shadow-sm">
                            </td>
                            <!-- Descripción del hito -->
                            <td class="px-4 py-2 border-b">
                                <textarea class="w-full rounded border-gray-300 shadow-sm" rows="2"></textarea>
                            </td>
                        </tr>
                    @endfor
                </tbody>
            </table>
            <div class="mt-4 flex justify-end">
                <button wire:click="terminarFoda"
                    class="px-6 py-2 bg-[#F5A89F] text-white rounded-md hover:bg-red-600 transition duration-200 ease-in-out">
                    Finalizar
                </button>
            </div>
        </div>
        <div class="mt-4">
            <button onclick="" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 pt-2 rounded">
                Salir
            </button>
        </div>
    </div>
</div>
