<div class="flex items-center space-x-4 w-[1300px] p-4 bg-white rounded-lg shadow-md">
    <!-- Fecha seleccionada -->
    <div class="bg-[#FFEEEC] text-[#cc928b] px-4 py-2 rounded-full w-40 cursor-pointer flex justify-center"
        wire:click="selectFecha('{{ $fechaSeleccionada }}')">
        {{ $fechaSeleccionada }}
    </div>
    <!-- Contenedor de fechas (scrollable) -->
    <div class="flex space-x-4 overflow-x-auto max-w-full w-full">
        @foreach ($fechas as $fecha)
            <button
                class="w-32 flex-shrink-0 px-4 py-2 rounded-full text-sm{{ $fecha == $fechaSeleccionada ? 'bg-[#FFEEEC] text-[#cc928b]' : 'text-gray-700 hover:bg-[#FFEEEC] hover:text-[#cc928b]' }}"
                wire:click="$set('fechaSeleccionada', '{{ $fecha }}')">
                {{ $fecha }}
            </button>
        @endforeach
    </div>
    <!-- Botón de guardar -->
    <button class="bg-gray-300 text-black px-4 py-1 rounded-md">
        Terminar
    </button>
</div>
