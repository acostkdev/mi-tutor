<div
    class="w-[90%] mx-auto bg-gray-100 p-4 rounded-xl shadow-sm flex justify-between items-center text-sm md:text-base min-h-[80px]">
    <div class="grid grid-cols-2 gap-x-8 gap-y-2 flex-1">
        <div><strong>Nombre del Responsable:</strong> {{ $responsable }}</div>
        <div><strong>Carrera:</strong> {{ $carrera }}</div>
        <div><strong>Estado:</strong> {{ $estado }}</div>
        <div><strong>Grupo:</strong> {{ $grupo }}</div>
    </div>
    <div class="ml-4">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black cursor-pointer hover:text-gray-600"
            fill="currentColor" viewBox="0 0 20 20">
            <path
                d="M10 6a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5a1.5 1.5 0 110-3 1.5 1.5 0 010 3z" />
        </svg>
    </div>
</div>