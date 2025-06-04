<div class="bg-white rounded-lg shadow-md flex flex-col sm:flex-row w-3/4 h-auto sm:h-[250px]">
    <!-- Línea roja al lado izquierdo (arriba en móviles) -->
    <div class="w-full sm:w-[5px] h-[5px] sm:h-auto bg-red-400 rounded-t-lg sm:rounded-t-none sm:rounded-l-lg"></div>

    <div class="flex justify-center items-center w-full p-4">
        <div class="w-full">
            <div class="flex justify-center lg:justify-start">
                <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-1 mb-4 sm:mb-2">
                    <span class="font-semibold text-lg">{{ $grupo }}</span>
                </div>
                <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-1 mb-4 sm:mb-2">
                    <span class="font-semibold text-lg">{{ $cicloEscolar }}</span>
                </div>
            </div>

            <div class="mb-4 bg-gray-200 w-3/4 flex justify-center flex-col lg:flex-row gap-4 lg:gap-12 p-4 rounded-lg mx-auto">
                <div class="flex flex-col items-center">
                    <h1 class="text-8xl overflow-x-auto overflow-y-hidden">{{$sesiones}}</h1>
                    <p class="text-lg">Sesiones</p>
                </div>
                <div class="flex flex-col items-center overflow-x-auto">
                    <h1 class="text-8xl">{{$promAsistencia}}%</h1>
                    <p class="text-lg">Asistencia alumnos</p>
                </div>
                <div class="flex flex-col items-center overflow-x-auto">
                    <h1 class="text-8xl">{{$atenciones}}</h1>
                    <p class="text-lg">Atenciones</p>
                </div>
            </div>

            <div class="text-right">
                <a href="{{ route('tutor.index') }}"
                    class="bg-blue-500 text-white px-4 py-2 mb-6 rounded-md hover:bg-blue-600 w-full sm:w-auto inline-block text-center">
                    Volver
                </a>
            </div>
        </div>
    </div>
</div>
