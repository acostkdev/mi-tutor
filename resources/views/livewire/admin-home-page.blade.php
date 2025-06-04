<div>
    <div class="grid grid-cols-[60%_auto] gap-x-10 mx-auto px-4 py-8 w-[90%]">

        <!-- Sección de datos generales -->
        <div>
            <div class=" h-fit  bg-white rounded-lg shadow-md max-w-md mx-auto w-full mb-8 sm:max-w-lg md:max-w-xl lg:max-w-2xl">
                <div class="bg-green-400 text-white p-2 rounded-t-lg text-center text-md">
                    <h1 class="font-bold">Bienvenido/a {{ $user->nombres }} {{ $user->apellidoPaterno }} {{ $user->apellidoMaterno }}</h1>
                </div>
                <div class="flex mb-2 p-2 items-center justify-center gap-1">
                    <p class="text-sm sm:text-base">Seleccione la opción que requiera de acuerdo a sus actividades en:</p>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-[25px] h-[25px] text-gray-800" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </div>
                <div class="bg-[#D9D9D9] px-2 py-1 rounded-e mb-2 w-fit h-fit">
                    <h2 class=" text-sm w-fit">Datos generales:</h2>
                </div>
                <div class="p-4">
                    <p class="text-xs sm:text-base">RFC: {{ $user->RFC }}</p>
                    <p class="text-xs sm:text-base">CURP: {{ $user->curp }}</p>
                </div>

            </div>

            <div class="bg-white rounded-lg shadow-md flex flex-col max-w-md mx-auto w-full sm:flex-col sm:max-w-lg md:max-w-xl lg:max-w-2xl">
                <div class="w-full h-[5px] sm:h-auto sm:w-[5px] bg-red-400 rounded-t-lg sm:rounded-tr-none sm:rounded-l-lg"></div>
                <div class="p-4">
                    <div class="bg-green-100 text-green-600 p-2 rounded-full w-fit mb-4">
                        <span class="font-semibold text-sm">Guía rápida del sistema</span>
                    </div>

                    <div class="flex items-start space-x-3 mb-3">
                        <!-- Inicio -->
                        <svg class="h-7 w-7 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 9.75L12 3l9 6.75V20.25A1.5 1.5 0 0119.5 21H4.5A1.5 1.5 0 013 20.25V9.75z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9" />
                        </svg>
                        <div>
                            <h6 class="font-semibold text-gray-800">Inicio:</h6>
                            <p class="text-gray-600 text-sm">Estas aquí.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 mb-3">
                        <!-- Lista -->
                        <svg class="h-7 w-7 text-gray-700" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z" />
                        </svg>
                        <div>
                            <h6 class="font-semibold text-gray-800">Lista:</h6>
                            <p class="text-gray-600 text-sm">Visualiza una lista completa de tutores y tutorados.</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 mb-3">
                        <!-- Actividades -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <div>
                            <h6 class="font-semibold text-gray-800">Actividades:</h6>
                            <p class="text-gray-600 text-sm">Aquí está tu banco de actividades, consulta el avance de tus tutorados en cada actividad, averigua si ya todos tus tutorados terminaron alguna actividad</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 mb-3">
                        <!-- Asistencia -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0" viewBox="0 0 24 32" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="2" width="18" height="28" rx="2" ry="2" stroke-width="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l3 3 5-5" />
                        </svg>
                        <div>
                            <h6 class="font-semibold text-gray-800">Asistencia:</h6>
                            <p class="text-gray-600 text-sm">Aquí podrás registrar la asistencia de tus tutorados a las sesiones de clase</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <!-- Reportes -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 flex-shrink-0 text-gray-800" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <div>
                            <h6 class="font-semibold text-gray-800">Reportes:</h6>
                            <p class="text-gray-600 text-sm">Aquí ve el resumen de tu desempeño y tus actividades realizadas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Información de Mirtutor -->
        <section class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">Información de Mirtutor</h2>
            <div class="prose prose-gray max-w-none">
                <p>En Mirtutor podría encontrar diferentes text para tu formación, entre las principales tenemos el examen de vocación, análisis FODA, línea de vida, examen de comprensión, lectura entre otros.</p>
                <p>Tu tutor estará al pendiente de tus resultados en estos text. Si requieres atención especial lo puedes pedir en el invadido de "Mi información", y lleva el formulario (tu tutor te dará seguimiento).</p>
                <p>Puedes consultar los resultados de los text en el cuaderno de actividades.</p>
            </div>
        </section>


    </div>
</div>
