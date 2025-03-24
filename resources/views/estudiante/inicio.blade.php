<x-estudiante-layout>
    <div class="flex justify-center items-start mx-auto max-w-6xl py-4">
        <!-- Left Column -->
        <div class="flex flex-col space-y-4 w-full max-w-lg mx-2">
            <!-- Tarjeta de Bienvenida -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <h2 class="text-lg text-center font-semibold bg-[#86A0FE] text-white p-2 rounded-t-lg">Bienvenido {{ $estudiante->name ?? 'Invitado' }}</h2>
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-sm">Seleccione la opción que requiera de acuerdo a sus actividades en:</p>
                        <i class="fas fa-bars text-gray-500"></i>
                    </div>
                    
                    <div class="mb-2">
                        <span class="text-sm font-semibold text-gray-600 bg-gray-200 p-1 rounded-md">Datos generales:</span>
                    </div>
                    
                    <div class="text-sm text-gray-700 mt-2">
                        <p>Matrícula: 01</p>
                        <p>Carrera deseada: Ingeniería en sistemas computacionales</p>
                        <p>Necesidad especial: <span class="bg-red-200 text-red-500 font-bold px-2 py-0.5 rounded">NO</span></p>
                    </div>
                </div>
            </div>

            <!-- Guía rápida del sistema -->
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <h2 class="text-lg font-bold bg-[#D9E4FF] text-[#7C93E5] p-2 rounded-t-lg">Guía rápida del sistema</h2>
                <div class="p-4">
                    <ul class="space-y-4 text-gray-700">
                        <li class="flex items-start">
                            <i class="fas fa-home text-gray-700 mr-2 mt-1"></i> 
                            <div>
                                <span class="font-medium">Inicio:</span> Estas aquí.
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-user text-gray-700 mr-2 mt-1"></i> 
                            <div>
                                <span class="font-medium">Mi información:</span> Aquí puedes consultar tu información general, editar tu información y si tienes alguna necesidad especial, puedes indicarlo.
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-book text-gray-700 mr-2 mt-1"></i> 
                            <div>
                                <span class="font-medium">Examen de vocación:</span> Aquí puedes realizar el examen de vocación y consultar los resultados del examen.
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-laptop text-gray-700 mr-2 mt-1"></i> 
                            <div>
                                <span class="font-medium">Libreta de actividades:</span> Aquí puedes realizar diferentes test y consultar resultados.
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="w-full max-w-md mx-2">
            <div class="bg-white shadow-md rounded-lg overflow-hidden h-full">
                <h2 class="text-lg font-bold bg-[#D9E4FF] text-[#7C93E5] p-2 rounded-t-lg">Información de MiTutor</h2>
                <div class="p-4">
                    <p class="text-gray-700 mb-4">
                        En MiTutor podrás encontrar diferentes test para tu formación, entre los principales tenemos el examen de vocación, análisis FODA, línea de vida, examen de comprensión lectora entre otros.
                    </p>
                    <p class="text-gray-700 mb-4">
                        Tu tutor estará al pendiente de tus resultados en estos test.
                    </p>
                    <p class="text-gray-700 mb-4">
                        Si requieres atención especial lo puedes pedir en el modulo de "Mi información" y llenar el formulario (tu tutor te dará seguimiento).
                    </p>
                    <p class="text-gray-700">
                        Puedes consultar los resultados de los test en el cuaderno de actividades.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-estudiante-layout>