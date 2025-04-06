<div class="bg-white p-4 rounded-lg shadow-md flex items-center justify-between w-[950px] my-[1px]">
    <span class="font-semibold text-gray-800">{{ $nombre }}</span>
    <span class="text-sm text-gray-600">{{ $carrera }}</span>
    <button wire:click="cambiarEstadoAsistencia" class="py-2 rounded-full w-24
            {{ $estadoAsistencia === 'Asistió' ? 'bg-green-400 text-white' : 'bg-red-400 text-white' }}">
        {{ $estadoAsistencia === 'Asistió' ? 'Asistió' : 'No asistió' }}
    </button>
</div>
