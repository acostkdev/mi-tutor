<div>
    @if ($reviewing)
        <div class="flex items-center justify-center">
            <div
                class="flex w-fit items-center space-x-2 bg-[#86A0FE] text-white px-4 mt-10 py-2 rounded-full shadow-md flex-grow-0">
                <img src="https://via.placeholder.com/32x32" alt="Foto de perfil" class="h-8 w-8 rounded-full">
                <span class="font-semibold text-sm">Saul Romero Cruz</span>
            </div>
        </div>
    @endif
    @if ($contestando)
        <div>
            <!-- ENCABEZADO -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-auto sm:mx-0 mb-4 sm:mb-2">
                    <span class="font-semibold text-lg">Examen Vocacional</span>
                </div>
                <!-- Indicador de progreso -->
                <div class="text-right text-gray-500 mb-4">
                    {{ $currentStep }} / 4
                </div>

                <!-- SECCIÓN 1 -->
                @if ($currentStep === 1)
                    <div class="space-y-4">
                        <!-- Pregunta 1 -->
                        <div>
                            <p class="font-medium mb-1">1. ¿Qué tipo de actividades disfrutas más en tu tiempo libre?
                            </p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Deporte</option>
                                <option>Arte</option>
                                <option>Lectura</option>
                            </select>
                        </div>

                        <!-- Pregunta 2 -->
                        <div>
                            <p class="font-medium mb-1">2. Si tuvieras un día libre para hacer lo que quisieras, ¿qué
                                harías?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Viajar</option>
                                <option>Estudiar</option>
                                <option>Descansar</option>
                            </select>
                        </div>

                        <!-- Pregunta 3 -->
                        <div>
                            <p class="font-medium mb-1">3. ¿Cómo te sientes al hablar en público?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Cómodo</option>
                                <option>Nervioso</option>
                                <option>Lo evito</option>
                            </select>
                        </div>

                        <!-- Pregunta 4 -->
                        <div>
                            <p class="font-medium mb-1">4. ¿Te gusta trabajar con computadoras y tecnología?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Sí</option>
                                <option>No</option>
                            </select>
                        </div>

                        <!-- Pregunta 5 -->
                        <div>
                            <p class="font-medium mb-1">5. ¿Prefieres resolver problemas matemáticos o escribir ensayos?
                            </p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Matemáticos</option>
                                <option>Ensayos</option>
                            </select>
                        </div>
                    </div>
                @endif

                <!-- SECCIÓN 2 -->
                @if ($currentStep === 2)
                    <div class="space-y-4">
                        <!-- Pregunta 6 -->
                        <div>
                            <label class="block font-medium mb-1">
                                6. ¿Cómo te sientes al analizar datos o resolver problemas lógicos?
                            </label>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Muy cómodo</option>
                                <option>Algo cómodo</option>
                                <option>No me gusta mucho</option>
                            </select>
                        </div>
                        <!-- Pregunta 7 -->
                        <div>
                            <label class="block font-medium mb-1">
                                7. ¿Qué tan bien se te da trabajar en equipo?
                            </label>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Muy bien</option>
                                <option>Regular</option>
                                <option>No mucho</option>
                            </select>
                        </div>
                        <!-- Pregunta 8 -->
                        <div>
                            <label class="block font-medium mb-1">
                                8. ¿Qué tipo de tareas disfrutas más?
                            </label>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Tareas manuales</option>
                                <option>Tareas analíticas</option>
                                <option>Tareas creativas</option>
                            </select>
                        </div>
                        <!-- Pregunta 9 -->
                        <div>
                            <label class="block font-medium mb-1">
                                9. ¿Te gustaría trabajar en un laboratorio haciendo investigaciones?
                            </label>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Sí, mucho</option>
                                <option>Me da igual</option>
                                <option>No me interesa</option>
                            </select>
                        </div>
                        <!-- Pregunta 10 -->
                        <div>
                            <label class="block font-medium mb-1">
                                10. ¿Qué prefieres: Diseñar una campaña publicitaria o escribir un código de software?
                            </label>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Diseñar una campaña publicitaria</option>
                                <option>Escribir un código de software</option>
                                <option>Ambos me interesan</option>
                            </select>
                        </div>
                    </div>
                @endif
                @if ($currentStep === 3)
                    <div class="space-y-4">
                        <!-- Pregunta 11 -->
                        <div>
                            <p class="font-medium mb-1">11. ¿Qué es lo más importante para ti en una carrera
                                profesional?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Salario competitivo</option>
                                <option>Estabilidad laboral</option>
                                <option>Crecimiento profesional</option>
                            </select>
                        </div>

                        <!-- Pregunta 12 -->
                        <div>
                            <p class="font-medium mb-1">12. ¿En qué ambiente de trabajo te sentirías más cómodo?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>En equipo</option>
                                <option>Independiente</option>
                                <option>Flexible</option>
                            </select>
                        </div>

                        <!-- Pregunta 13 -->
                        <div>
                            <p class="font-medium mb-1">13. ¿Qué tipo de problemas te gustaría resolver en el futuro?
                            </p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Técnicos</option>
                                <option>Humanos o sociales</option>
                                <option>Creativos</option>
                            </select>
                        </div>

                        <!-- Pregunta 14 -->
                        <div>
                            <p class="font-medium mb-1">14. ¿Prefieres un trabajo con horarios fijos o uno con más
                                flexibilidad?
                            </p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Horarios fijos</option>
                                <option>Flexibilidad horaria</option>
                            </select>
                        </div>

                        <!-- Pregunta 15 -->
                        <div>
                            <p class="font-medium mb-1">15. ¿Cómo te gustaría que fuera tu día de trabajo ideal?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Con rutinas definidas</option>
                                <option>Con variedad de actividades</option>
                                <option>En constante cambio</option>
                            </select>
                        </div>
                    </div>
                @endif
                @if ($currentStep === 4)
                    <div class="space-y-4">
                        <!-- Pregunta 16 -->
                        <div>
                            <p class="font-medium mb-1">16. ¿Cuál de estas materias disfrutas más?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Matemáticas</option>
                                <option>Lengua y Literatura</option>
                                <option>Ciencias Naturales</option>
                            </select>
                        </div>

                        <!-- Pregunta 17 -->
                        <div>
                            <p class="font-medium mb-1">17. ¿Te gustaría trabajar en salud o ciencias médicas?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Sí, me interesa</option>
                                <option>No mucho</option>
                                <option>Indeciso</option>
                            </select>
                        </div>

                        <!-- Pregunta 18 -->
                        <div>
                            <p class="font-medium mb-1">18. ¿Qué tipo de herramientas disfrutas más usar?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Herramientas manuales</option>
                                <option>Computadoras y software</option>
                                <option>Materiales artísticos</option>
                            </select>
                        </div>

                        <!-- Pregunta 19 -->
                        <div>
                            <p class="font-medium mb-1">19. Si tuvieras que elegir, ¿Qué prefieres?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Trabajar con personas</option>
                                <option>Trabajar con datos</option>
                                <option>Trabajar con cosas</option>
                            </select>
                        </div>

                        <!-- Pregunta 20 -->
                        <div>
                            <p class="font-medium mb-1">20. ¿Te gustaría liderar un equipo de trabajo?</p>
                            <select class="w-full border-gray-300 rounded-md shadow-sm">
                                <option>--Seleccione una opción--</option>
                                <option>Sí</option>
                                <option>No</option>
                                <option>Tal vez</option>
                            </select>
                        </div>
                    </div>
                @endif

                <!-- Botones -->
                <div class="flex justify-end gap-2 mt-6">
                    @if ($currentStep == 1)
                        <button onclick="" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded">
                            Salir
                        </button>
                        <button wire:click="nextStep"
                            class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition duration-200 ease-in-out">
                            Siguiente
                        </button>
                    @elseif ($currentStep > 1 && $currentStep < 4)
                        <button wire:click="prevStep"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded">
                            Regresar
                        </button>
                        <button wire:click="nextStep"
                            class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition duration-200 ease-in-out">
                            Siguiente
                        </button>
                    @elseif ($currentStep === 4)
                        <button wire:click="prevStep"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-4 py-2 rounded">
                            Regresar
                        </button>
                        <button wire:click="terminarExamen"
                            class="px-6 py-2 bg-[#F5A89F] text-white rounded-md hover:bg-red-600 transition duration-200 ease-in-out">
                            Terminar
                        </button>
                    @endif
                </div>


            </div>
        </div>
    @else
        <div class="h-full flex flex-col justify-center items-center py-8 px-4"> {{-- Changed to flex-col and items-center to manage button placement --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-7xl w-full">

                <div class="bg-white rounded-lg shadow p-4">
                    {{-- Colores estándar de Tailwind CSS. Asegúrate de que 'bg-custom-blue' esté definido en tu tailwind.config.js o cámbialo a un color estándar como 'bg-blue-600' --}}
                    <div class="bg-custom-blue text-white px-4 py-2 rounded-full inline-block mb-4">
                        Sección: Carreras Recomendadas
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Propósito de esta sección para el tutor:
                    </h3>
                    <div class="space-y-3">
                        <p class="text-gray-700">
                            {!! nl2br(e($descripcionCarrerasRecomendadas)) !!}
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4">
                    {{-- Colores estándar de Tailwind CSS. Asegúrate de que 'bg-custom-purple' esté definido o cámbialo a 'bg-purple-600' --}}
                    <div class="bg-custom-purple text-white px-4 py-2 rounded-full inline-block mb-4">
                        Sección: Resumen de Resultados
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Propósito de esta sección para el tutor:
                    </h3>
                    <div class="rounded-lg p-4">
                        <p class="text-gray-700">
                            {!! nl2br(e($descripcionResumenResultados)) !!}
                        </p>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-4">
                    {{-- Colores estándar de Tailwind CSS. Asegúrate de que 'bg-custom-pink' esté definido o cámbialo a 'bg-pink-600' --}}
                    <div class="bg-custom-pink text-white px-4 py-2 rounded-full inline-block mb-4">
                        Sección: Recomendaciones Generales
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Propósito de esta sección para el tutor:
                    </h3>
                    <div class="space-y-3 text-gray-700 text-sm leading-relaxed">
                        @foreach ($descripcionRecomendacionesGenerales as $parrafo)
                            <p>{!! nl2br(e($parrafo)) !!}</p>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Botón "Terminar" colocado fuera de la cuadrícula de 3 columnas pero dentro del contenedor principal --}}
            <div class="flex justify-end w-full max-w-7xl mt-8"> {{-- Added mt-8 for margin-top --}}
                <button wire:click="terminarExamen"
                    class="px-6 py-2 bg-[#F5A89F] text-white rounded-md hover:bg-red-600 transition duration-200 ease-in-out">
                    Terminar
                </button>
            </div>
        </div>
    @endif
</div>
