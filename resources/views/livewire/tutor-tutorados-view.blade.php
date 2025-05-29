<div class="w-full">

    {{-- Poner foreach para los mensos --}}
    <div class="flex flex-col items-center">
        <div class="px-4 py-6 w-[80%] lg:w-[50%] mx-auto">
            {{-- Barra de Búsqueda --}}
            <div class="relative w-full">
                <input type="text" wire:model.live.debounce.300ms="search" {{-- .live para búsqueda en tiempo real, .debounce para no sobrecargar el servidor --}}
                    placeholder="Buscar alumno..."
                    class="pl-10 pr-4 py-2 border border-gray-500 rounded-full w-full
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent
                               shadow-sm transition duration-150 ease-in-out">
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-600" fill="none"
                    stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
        <div
            class="bg-white w-[80%] p-4 rounded-lg shadow-md flex flex-col md:flex-row items-center justify-between gap-4 md:gap-8 my-[1px]">
            <div
                class="flex-grow flex flex-col md:flex-row items-center md:items-baseline space-y-1 md:space-y-0 md:space-x-4 w-full md:w-auto">
                <span class="font-semibold text-gray-800 text-base text-center md:text-left">
                    {{ $nombre }} {{-- Asegúrate de que tu modelo tenga 'nombre_completo' --}}
                </span>

                <span class="text-sm text-gray-600 hidden md:block text-center md:text-left">
                    {{ $carrera }} {{-- Asegúrate de que tu modelo tenga 'carrera' --}}
                </span>
            </div>

            {{-- Secciones de Actividades, Asistencia, Necesidad y Botón "Ver más" --}}
            {{-- En pantallas pequeñas, estos se apilarán verticalmente.
             En md+, volverán a estar en fila y se empujarán a la derecha. --}}
            <div
                class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 ml-0 sm:ml-auto w-full sm:w-auto justify-center">

                {{-- Porcentaje de Actividades --}}
                <div class="text-center flex-shrink-0">
                    <span class="block text-xs text-gray-500 mb-0.5">Actividades</span>
                    @php
                        $porcActividades = $porcActividades ?? 0; // Fallback por si no viene definido
                        $actividadesColorClass = 'bg-gray-200 text-gray-800'; // Default
                        if ($porcActividades >= 80) {
                            $actividadesColorClass = 'bg-green-100 text-green-800';
                        } elseif ($porcActividades >= 50) {
                            $actividadesColorClass = 'bg-yellow-100 text-yellow-800';
                        } else {
                            $actividadesColorClass = 'bg-red-100 text-red-800';
                        }
                    @endphp
                    <span
                        class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $actividadesColorClass }}">
                        {{ $porcActividades }}%
                    </span>
                </div>

                {{-- Porcentaje de Asistencia --}}
                <div class="text-center flex-shrink-0">
                    <span class="block text-xs text-gray-500 mb-0.5">Asistencia</span>
                    @php
                        $porcAsistencias = $porcAsistencias ?? 0; // Fallback por si no viene definido
                        $asistenciaColorClass = 'bg-gray-200 text-gray-800'; // Default
                        if ($porcAsistencias >= 80) {
                            $asistenciaColorClass = 'bg-green-100 text-green-800';
                        } elseif ($porcAsistencias >= 50) {
                            $asistenciaColorClass = 'bg-yellow-100 text-yellow-800';
                        } else {
                            $asistenciaColorClass = 'bg-red-100 text-red-800';
                        }
                    @endphp
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $asistenciaColorClass }}">
                        {{ $porcAsistencias }}%
                    </span>
                </div>

                {{-- Necesidad --}}
                <div class="text-center flex-shrink-0">
                    <span class="block text-xs text-gray-500 mb-0.5">Necesidad</span>
                    @php
                        $necesidad = $necesidad ?? 'NO'; // Fallback
                        $necesidadColorClass = 'bg-gray-200 text-gray-800'; // Default
                        if (strtoupper($necesidad) === 'SI') {
                            // Según la imagen, 'SI' es un tipo de alerta, lo pondremos rojo claro como en las otras categorías.
                            $necesidadColorClass = 'bg-red-100 text-red-800';
                        } else {
                            // Assume 'NO'
                            $necesidadColorClass = 'bg-green-100 text-green-800'; // O un color más neutro si 'NO' no indica algo bueno
                        }
                    @endphp
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $necesidadColorClass }}">
                        {{ strtoupper($necesidad) }}
                    </span>
                </div>

                {{-- Botón "Ver más" --}}
                <button wire:click="verDetalles"
                    class="px-5 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-opacity-75 flex-shrink-0 w-full sm:w-auto">
                    Ver más
                </button>
            </div>
        </div>
    </div>
</div>
