
<div class="bg-white p-4 rounded-lg shadow-md flex flex-wrap items-center justify-between w-full max-w-[950px] my-[1px]">
    <!-- Nombre (siempre visible) -->
    <span class="font-semibold text-gray-800 text-base">
        {{ $nombre }}
    </span>

    <!-- Carrera (oculta en móviles, visible en md+) -->
    <span class="text-sm text-gray-600 hidden md:block">
        {{ $carrera }}
    </span>

    <!-- Botón (flexible) -->
    <button wire:click="cambiarEstadoAsistencia"
        class="py-2 px-4 rounded-full text-sm w-24 text-center
            {{ $estadoAsistencia === 'Asistió' ? 'bg-green-400 text-white' : 'bg-red-400 text-white' }}">
        {{ $estadoAsistencia === 'Asistió' ? 'Asistió' : 'No asistió' }}
    </button>
</div>

