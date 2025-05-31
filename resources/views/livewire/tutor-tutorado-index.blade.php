<div class="mx-auto px-4 py-8 w-full h-full flex items-center justify-center">
    {{-- Contenedor principal de las tarjetas, usando grid para layout responsivo --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 w-[80%]">
        {{-- Primera columna (o fila completa en móvil) --}}
        <div class="md:col-span-1">
            <div class="bg-white p-4 rounded-lg shadow-md mb-4 flex flex-col md:flex-row items-center gap-4">
                <div
                    class="flex-shrink-0 w-24 h-24 md:w-32 md:h-32 rounded-full overflow-hidden border-2 border-gray-200">
                    {{-- Aquí iría la imagen del alumno --}}
                    <img src="https://img.freepik.com/foto-gratis/retrato-hombre-blanco-aislado_53876-40306.jpg?semt=ais_hybrid&w=740"
                        alt="Foto de {{ $alumno->nombre }}" class="w-full h-full object-cover">
                </div>

                <div class="flex-grow text-center md:text-left">
                    <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-auto sm:mx-0 mb-4 sm:mb-2">
                        <span class="font-semibold text-lg">Información General</span>
                    </div>
                    <span class="block text-sm font-medium text-gray-600 mb-2">
                        MATRICULA: <span class="font-bold text-red-500">{{ $alumno->matricula ?? 'N/A' }}</span>
                    </span>
                    <div class="text-sm text-gray-700 space-y-1">
                        <p><strong>Nombre:</strong> {{ $alumno->nombre }}</p>
                        <p><strong>Apellido paterno:</strong> {{ $alumno->apellido_paterno }}</p>
                        <p><strong>Apellido materno:</strong> {{ $alumno->apellido_materno }}</p>
                        <p><strong>Fecha de nacimiento:</strong>
                            {{ \Carbon\Carbon::parse($alumno->fecha_nacimiento)->format('d/m/Y') }}</p>
                        <p><strong>Género:</strong> {{ $alumno->genero }}</p>
                        <p><strong>CURP:</strong> {{ $alumno->curp }}</p>
                        @if (isset($alumno->tutor_asignado))
                            {{-- Si tienes un campo para el tutor asignado --}}
                            <p><strong>Tutor asignado:</strong> {{ $alumno->tutor_asignado }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Segunda columna (o debajo en móvil) --}}
        <div class="md:col-span-1">
            <div class="bg-white p-4 rounded-lg shadow-md mb-4">
                <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-auto sm:mx-0 mb-4 sm:mb-2">
                    <span class="font-semibold text-lg">Necesidad especial</span>
                </div>

                <div class="text-sm text-gray-700 space-y-1 mt-2">
                    <p><strong>Discapacidad:</strong> <span
                            class="{{ strtoupper($alumno->discapacidad ?? 'NO') === 'SI' ? 'text-red-600 font-semibold' : 'text-green-600' }}">{{ strtoupper($alumno->discapacidad ?? 'NO') }}
                            CONFIRMADO</span></p>
                    <p><strong>Enfermedad:</strong> <span
                            class="{{ strtoupper($alumno->enfermedad ?? 'NO') === 'SI' ? 'text-red-600 font-semibold' : 'text-green-600' }}">{{ strtoupper($alumno->enfermedad ?? 'NO') }}</span>
                    </p>
                    <p><strong>Condición especial:</strong> <span
                            class="{{ strtoupper($alumno->condicion_especial ?? 'NO') === 'SI' ? 'text-red-600 font-semibold' : 'text-green-600' }}">{{ strtoupper($alumno->condicion_especial ?? 'NO') }}</span>
                    </p>
                </div>
                <div class="mt-4 text-right">
                    <button wire:click=""
                        class="w-full md:w-28 sm:w-auto px-5 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300
                                       transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-400
                                       focus:ring-opacity-75 text-sm">
                        Consultar
                    </button>
                </div>
            </div>
        </div>

        <div class="col-span-full">
            <div class="bg-white p-4 rounded-lg shadow-md mb-4">
                <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-auto sm:mx-0 mb-4 sm:mb-2">
                    <span class="font-semibold text-lg">Actividades</span>
                </div>
                {{-- Contenedor con altura máxima y scroll --}}
                <div class="space-y-3 mt-3 max-h-40 overflow-y-auto">
                    @forelse ($alumno->actividades as $actividad)
                        <div
                            class="flex flex-col sm:flex-row items-start sm:items-center p-3 border border-gray-200 rounded-md">
                            <div class="flex items-center flex-grow mb-2 sm:mb-0">
                                <span
                                    class="font-bold text-gray-700 mr-4 flex-shrink-0">{{ $actividad->numero }}</span>
                                <span class="text-gray-800 flex-grow">{{ $actividad->nombre }}</span>
                            </div>

                            <div
                                class="flex flex-col sm:flex-row items-start sm:items-center ml-0 sm:ml-4 flex-shrink-0 w-full sm:w-auto">
                                @php
                                    // Determina el color y texto del estado de la actividad
                                    $estadoColorClass = 'bg-gray-100 text-gray-800'; // Default
                                    $estadoText = $actividad->estado ?? 'Sin estado';
                                    $circleClass = 'w-3 h-3 rounded-full';

                                    switch (strtoupper($actividad->estado)) {
                                        case 'COMPLETADA':
                                            $estadoColorClass = 'bg-green-100 text-green-800';
                                            $circleClass .= ' bg-green-500';
                                            break;
                                        case 'EN CURSO':
                                            $estadoColorClass = 'bg-yellow-100 text-yellow-800';
                                            $circleClass .= ' bg-yellow-500';
                                            break;
                                        case 'SIN COMENZAR':
                                            $estadoColorClass = 'bg-gray-100 text-gray-800';
                                            $circleClass .= ' bg-gray-500';
                                            break;
                                        default:
                                            $estadoColorClass = 'bg-gray-100 text-gray-800';
                                            $circleClass .= ' bg-gray-500';
                                            break;
                                    }
                                @endphp
                                <span
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $estadoColorClass }} mb-2 sm:mb-0 sm:mr-2">
                                    <span class="{{ $circleClass }} mr-1"></span>
                                    {{ $estadoText }}
                                </span>

                                {{-- "Ver" Button --}}
                                <button wire:click=""
                                    class="w-full md:w-28 sm:w-auto px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300
                                       transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-400
                                       focus:ring-opacity-75 text-sm">
                                    Ver
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-4">No hay actividades registradas para este alumno.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
