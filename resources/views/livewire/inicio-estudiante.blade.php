<!-- resources/views/livewire/inicio-estudiante.blade.php -->
<div class="w-full">
    <!-- Bienvenida Banner -->
    <div class="bg-blue-400 text-white rounded-lg p-4 mb-4 text-center">
        <h1 class="text-xl font-medium">Bienvenido </h1>
    </div>

    <!-- Selección de opciones -->
    <div class="bg-white rounded-lg shadow mb-6 overflow-hidden">
        <div class="p-4 flex justify-between items-center">
            <p class="text-gray-800">Seleccione la opción que requiera de acuerdo a sus actividades en:</p>
            <button class="text-gray-700">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Datos generales -->
        <div class="bg-gray-100 p-4">
            <h2 class="font-medium text-gray-800 mb-2">Datos generales:</h2>
            <div class="space-y-1">
                <p><span class="font-medium">Matrícula:</span> {{ $matricula ?? '01' }}</p>
                <p><span class="font-medium">Carrera deseada:</span> {{ $carreraDeseada ?? 'Ingeniería en sistemas computacionales' }}</p>
                <p>
                    <span class="font-medium">Necesidad especial:</span>
                    <span class="bg-red-100 text-red-600 px-2 py-0.5 rounded text-sm">{{ $necesidadEspecial ?? 'NO' }}</span>
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Guía rápida del sistema -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-4">
                <h2 class="text-xl font-medium text-blue-400 mb-4">Guía rápida del sistema</h2>

                <div class="space-y-6">
                    <!-- Inicio -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Inicio:</h3>
                            <p class="text-gray-600">Estás aquí.</p>
                        </div>
                    </div>

                    <!-- Mi información -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Mi información:</h3>
                            <p class="text-gray-600">Aquí puedes consultar tu información general, editar tu información y si tienes alguna necesidad especial, puedes indicarlo.</p>
                        </div>
                    </div>

                    <!-- Examen de vocación -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Examen de vocación:</h3>
                            <p class="text-gray-600">Aquí puedes realizar el examen de vocación y consultar los resultados del examen.</p>
                        </div>
                    </div>

                    <!-- Libreta de actividades -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Libreta de actividades:</h3>
                            <p class="text-gray-600">Aquí puedes realizar diferentes test y consultar resultados.</p>
                        </div>
                    </div>

                    <!-- Citas -->
                    <div class="flex items-start">
                        <div class="flex-shrink-0 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="font-medium text-gray-800">Citas:</h3>
                            <p class="text-gray-600">Aquí puedes visualizar las citas que tienes en caso de que tengas registrada alguna necesidad especial.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información de MiTutor -->
        <div class="bg-white rounded-lg shadow border border-blue-100">
            <div class="p-4">
                <h2 class="text-xl font-medium text-blue-400 mb-4">Información de MiTutor</h2>

                <div class="text-gray-700 space-y-4">
                    <p>En MiTutor podrás encontrar diferentes test para tu formación, entre los principales tenemos el examen de vocación, análisis FODA, línea de vida, examen de comprensión lectora entre otros.</p>

                    <p>Tu tutor estará al pendiente de tus resultados en estos test.</p>

                    <p>Si requieres atención especial lo puedes pedir en el modulo de "Mi información" y llenar el formulario (tu tutor te dará seguimiento).</p>

                    <p>Puedes consultar los resultados de los test en el cuaderno de actividades.</p>
                </div>
            </div>
        </div>
    </div>
</div>
