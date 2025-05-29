<div class="space-y-4">
    @foreach ($tutores as $tutor)
        <div
            class="w-[90%] mx-auto bg-gray-100 px-4 py-2 rounded-xl shadow-inner flex justify-between items-center text-xs md:text-base h-auto">
            <div class="grid grid-cols-2 gap-x-8 gap-y-2 flex-1">
                <div><strong class="text-base font-medium">Nombre del Responsable:</strong> {{ $tutor->nombres }}
                    {{ $tutor->apellidoPaterno }} {{ $tutor->apellidoMaterno }}</div>
                <div><strong class="text-base font-medium">Carrera:</strong> {{ $tutor->especialidad }}</div>
                <div><strong class="text-base font-medium">Estado:</strong> {{ $tutor->estado }}</div>
                <div><strong class="text-base font-medium">Grupo:</strong> {{ $tutor->grupo->letra ?? 'N/A' }}</div>
            </div>
            <div class="ml-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-black cursor-pointer hover:text-gray-600"
                    fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 6a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 5a1.5 1.5 0 110-3 1.5 1.5 0 010 3z" />
                </svg>
            </div>
        </div>
    @endforeach
</div>