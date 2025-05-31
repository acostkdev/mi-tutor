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
