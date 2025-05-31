<div class="mx-auto px-4 py-8 w-full flex items-center justify-center">
    <div class="w-full flex items-center justify-center">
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
                        <div class="text-sm text-gray-700 space-y-2 mt-2">
                            <div>
                                <p><strong>Discapacidad:</strong></p>
                                <div class="flex flex-nowrap overflow-x-auto py-1 space-x-2">
                                    <span
                                        class="flex-shrink-0 bg-yellow-200 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Pie
                                        plano</span>
                                    <span
                                        class="flex-shrink-0 bg-yellow-200 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">En
                                        revisión</span>
                                    <span
                                        class="flex-shrink-0 bg-yellow-200 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Discapacidad
                                        visual leve</span>
                                    <span
                                        class="flex-shrink-0 bg-yellow-200 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Movilidad
                                        reducida permanente</span>
                                    <span
                                        class="flex-shrink-0 bg-yellow-200 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Deterioro
                                        cognitivo moderado</span>
                                </div>
                            </div>

                            <div>
                                <p><strong>Enfermedad:</strong></p>
                                <div class="flex flex-nowrap overflow-x-auto py-1 space-x-2">
                                    <span
                                        class="flex-shrink-0 bg-gray-200 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">No
                                        aplica</span>
                                </div>
                            </div>

                            <div>
                                <p><strong>Condición especial:</strong></p>
                                <div class="flex flex-nowrap overflow-x-auto py-1 space-x-2">
                                    <span
                                        class="flex-shrink-0 bg-blue-200 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Adicción
                                        a las lootboxes</span>
                                    <span
                                        class="flex-shrink-0 bg-blue-200 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Adicción
                                        a las lootboxes</span>
                                    <span
                                        class="flex-shrink-0 bg-blue-200 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Adicción</span>
                                    <span
                                        class="flex-shrink-0 bg-blue-200 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Familia
                                        monoparental numerosa</span>
                                    <span
                                        class="flex-shrink-0 bg-blue-200 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Victima
                                        de violencia de género</span>
                                    <span
                                        class="flex-shrink-0 bg-blue-200 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Desempleo
                                        de larga duración</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- La tarjeta de actividades siempre ocupará todo el ancho en móviles y md+.
                En la imagen original, está debajo de ambas columnas. --}}
            <div class="col-span-full">
                <div class="bg-white p-4 rounded-lg shadow-md mb-4">
                    <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-auto sm:mx-0 mb-4 sm:mb-2">
                        <span class="font-semibold text-lg text-[#F5A89F]">Estado de atención</span>
                    </div>
                    <div class="space-y-3 mt-3">
                        <div class="flex items-center p-3 border border-gray-200 rounded-md">
                            <div class="flex flex-wrap items-center gap-2 flex-grow">
                                <span
                                    class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Adicción
                                    a las lootboxes</span>
                                <span
                                    class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">C.
                                    Especial</span>
                                <span
                                    class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">En
                                    atención</span>
                                <span
                                    class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Psicología</span>
                                <span class="text-gray-800 text-sm font-medium ml-2">Cita el día 27 de febrero</span>
                                <span class="text-gray-800 text-sm font-medium">8:00 am</span>
                            </div>
                        </div>

                        <div class="flex items-center p-3 border border-gray-200 rounded-md">
                            <div class="flex flex-wrap items-center gap-2 flex-grow">
                                <span
                                    class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Pie
                                    plano</span>
                                <span
                                    class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Discapacidad</span>
                                <span
                                    class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">En
                                    revisión</span>
                                <span
                                    class="bg-yellow-100 text-yellow-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Enfermería</span>
                                <span class="text-gray-800 text-sm font-medium ml-2">Cita el día 2 de marzo</span>
                                <span class="text-gray-800 text-sm font-medium">8:00 am</span>
                            </div>
                        </div>

                        <div class="flex items-center p-3 border border-gray-200 rounded-md">
                            <div class="flex flex-wrap items-center gap-2 flex-grow">
                                <span
                                    class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Pie
                                    plano</span>
                                <span
                                    class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Discapacidad</span>
                                <span
                                    class="bg-gray-200 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Por
                                    definir</span>
                                <span
                                    class="bg-gray-200 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded-full">Enfermería</span>
                                <span class="text-gray-800 text-sm font-medium ml-2">Pendiente</span>
                                <span class="text-gray-800 text-sm font-medium">-</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end mt-4">
                        <button wire:click="openModal()"
                            class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold py-2 px-4 rounded-md shadow">
                            Agregar necesidad
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Livewire Modal --}}
    @if ($showModal)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-lg w-full p-6 relative">
                <div class="flex justify-between items-center mb-4">
                    <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max">
                        <span class="font-semibold text-lg">Agregar atención</span>
                    </div>
                    <button wire:click="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                        &times;
                    </button>
                </div>

                <div class="space-y-4">
                    <div>
                        <label for="problema" class="block text-sm font-medium text-gray-700 mb-1">Problema:</label>
                        <input type="text" id="problema" placeholder="Ingrese el problema a atender"
                            wire:model="problema"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                                  focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <div>
                        <label for="departamento"
                            class="block text-sm font-medium text-gray-700 mb-1">Departamento</label>
                        <select id="departamento" wire:model="departamento"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 bg-white rounded-md shadow-sm
                                   focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="" disabled selected>Departamento</option>
                            <option value="psicologia">Psicología</option>
                            <option value="enfermeria">Enfermería</option>
                            <option value="trabajo_social">Trabajo Social</option>
                            <option value="administracion">Administración</option>
                        </select>
                    </div>

                    <div>
                        <label for="descripcion" class="block text-sm font-medium text-gray-700 mb-1">Agregar
                            Descripción</label>
                        <textarea id="descripcion" rows="4" placeholder="Agregar Descripción" wire:model="descripcion"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm
                                     focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm resize-y"></textarea>
                    </div>
                </div>

                <div class="flex justify-end mt-6">
                    <button wire:click="saveAttention()"
                        class="px-5 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400
                           transition duration-150 ease-in-out focus:outline-none focus:ring-2 focus:ring-gray-400
                           focus:ring-opacity-75">
                        Aceptar
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
