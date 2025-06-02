<div class="h-fit w-fit flex flex-col items-center justify-center">
    @if ($reviewing)
        <div class="flex items-center space-x-2 bg-[#86A0FE] text-white px-4 mt-10 py-2 rounded-full shadow-md">
            <img src="https://via.placeholder.com/32x32" alt="Foto de perfil" class="h-8 w-8 rounded-full">
            <span class="font-semibold text-sm">Saul Romero Cruz</span>
        </div>
    @endif
    @if (!$fodaCompleted)
        <div class="bg-white p-6 rounded-lg shadow-lg max-w-lg mx-auto my-4">
            {{-- Encabezado del Card: Muestra el título de la sección y el progreso --}}
            <div class="flex justify-between items-center border-b pb-4 mb-2">
                <div class="bg-[#FFEEEC] text-[#F5A89F] p-2 rounded-full w-max mx-auto sm:mx-0 mb-4 sm:mb-2">
                    <span class="font-semibold text-lg">Análisis FODA ({{ $currentSectionName }})</span>
                </div>
                <span class="text-gray-600">{{ $currentSectionIndex + 1 }} / {{ $totalSections }}</span>
            </div>

            {{-- Contenedor de Preguntas CON SCROLL: Cuando el contenido desborda, aparece una barra de desplazamiento --}}
            {{-- Le damos una altura máxima (max-h-96, que es 24rem o 384px) y overflow-y-auto para el scroll vertical --}}
            <div class="space-y-8 max-h-96 overflow-y-auto pr-4">
                <div class="mb-6 text-gray-700 text-sm">
                    @if ($currentSectionName === 'Fortalezas')
                        <p class="italic">
                            En esta sección, identifica las Fortalezas del tutorado. El tutorado piensa en aquellos
                            atributos internos y positivos que le dan una ventaja competitiva o que hace
                            excepcionalmente
                            bien.
                        </p>
                    @elseif ($currentSectionName === 'Oportunidades')
                        <p class="italic">
                            Ahora, el tutorado explora las Oportunidades. Son factores externos y positivos que podrá
                            aprovechar
                            para impulsar su proyecto de vida. Consideran tendencias del mercado, nuevas tecnologías, o
                            cambios
                            en el
                            entorno que lo beneficien.
                        </p>
                    @elseif ($currentSectionName === 'Debilidades')
                        <p class="italic">
                            Para que el tutorado analice sus Debilidades. Son los atributos internos y negativos de su
                            persona
                            o que limitan su capacidad. Reflexiona sobre lo que podría mejorar o las
                            áreas
                            donde es vulnerable.
                        </p>
                    @elseif ($currentSectionName === 'Amenazas')
                        <p class="italic">
                            Finalmente, identifica las Amenazas. Estos son factores externos que podrían perjudicar
                            su
                            desempeño. Piensa en obstáculos, riesgos del entorno o la competencia que
                            están
                            fuera de su control.
                        </p>
                    @endif
                </div>
                @foreach ($currentQuestions as $index => $qData)
                    <div>
                        <hr class="w-full bg-[#FFEEEC] h-2 rounded-t-md">
                        {{-- Etiqueta de la pregunta --}}
                        <label class="block text-gray-700 font-medium mb-3 text-lg">
                            {{ $index + 1 }}. {{ $qData['question'] }}
                        </label>
                        {{-- Contenedor de opciones: Grid para organizar las respuestas en 1 o 2 columnas --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pl-4">
                            @foreach ($qData['options'] as $option)
                                <div class="flex items-center">
                                    {{-- Checkbox para selección múltiple --}}
                                    <input type="checkbox"
                                        id="question_{{ $currentSectionIndex }}_{{ $index }}_option_{{ Str::slug($option) }}"
                                        wire:model.live="answers.{{ $currentSectionName }}.{{ $index }}"
                                        value="{{ $option }}"
                                        class="form-checkbox h-5 w-5 text-red-600 rounded focus:ring-red-500 cursor-not-allowed disabled">
                                    {{-- Etiqueta del checkbox, vinculada al ID del input para accesibilidad --}}
                                    <label
                                        for="question_{{ $currentSectionIndex }}_{{ $index }}_option_{{ Str::slug($option) }}"
                                        class="ml-2 text-gray-700">
                                        {{ $option }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        {{-- Mensaje de error para validación --}}
                        @error('answers.' . $currentSectionName . '.' . $index)
                            <span class="text-red-500 text-sm mt-2 block">{{ $message }}</span>
                        @enderror
                    </div>
                @endforeach
            </div>

            {{-- Controles de navegación/Envío: Botones "Atrás", "Siguiente" o "Enviar" --}}
            <div class="flex justify-end space-x-4 mt-8">
                {{-- Botón "Atrás" --}}
                <button wire:click="previousPage" @if ($currentSectionIndex === 0) disabled @endif
                    class="px-6 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed transition duration-200 ease-in-out">
                    Atrás
                </button>

                {{-- Botón "Siguiente" (si no es la última sección) o "Enviar" (si es la última sección) --}}
                @if ($currentSectionIndex < $totalSections - 1)
                    <button wire:click="nextPage"
                        class="px-6 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition duration-200 ease-in-out">
                        Siguiente
                    </button>
                @else
                    {{-- Botón "Enviar" en la última sección --}}
                    <button wire:click="terminarFoda"
                        class="px-6 py-2 bg-[#F5A89F] text-white rounded-md hover:bg-red-600 transition duration-200 ease-in-out">
                        Terminar
                    </button>
                @endif
            </div>

            {{-- Mensaje de éxito o notificación (opcional, se muestra después de submitFoda) --}}
            @if (session()->has('message'))
                <div class="mt-4 p-3 bg-green-100 text-green-700 rounded-md">
                    {{ session('message') }}
                </div>
            @endif
        </div>
    @else
        {{-- Aquí está el contenido que se muestra cuando fodaCompleted es true (el resumen) --}}
        <div class="flex flex-col items-center justify-center px-4 h-full">

            {{-- Círculo Central para Mobile (visible solo en pantallas pequeñas) --}}
            <div
                class="block md:hidden w-64 h-64 bg-teal-600 rounded-full flex flex-col items-center justify-center shadow-xl mb-8 mx-auto">
                <div class="grid grid-cols-2 gap-0 w-full h-full text-white text-center font-bold text-4xl">
                    <div class="flex items-center justify-center relative border-r border-b border-teal-500 p-2">
                        F
                        <span class="absolute bottom-2 text-sm font-normal">Fortalezas</span>
                    </div>
                    <div class="flex items-center justify-center relative border-b border-teal-500 p-2">
                        A
                        <span class="absolute bottom-2 text-sm font-normal">Amenazas</span>
                    </div>
                    <div class="flex items-center justify-center relative border-r border-teal-500 p-2">
                        <span class="absolute top-2 text-sm font-normal">Oportunidades</span>
                        O
                    </div>
                    <div class="flex items-center justify-center relative p-2">
                        <span class="absolute top-2 text-sm font-normal">Debilidades</span>
                        D
                    </div>
                </div>
            </div>

            {{-- Contenedor principal del diagrama FODA --}}
            <div
                class="flex flex-col items-center md:grid md:grid-cols-2 gap-x-8 gap-y-6 max-w-6xl w-full mx-auto relative p-4">

                {{-- Nube Superior Izquierda: Fortalezas --}}
                <div
                    class="p-4 rounded-lg shadow-md bg-white text-left h-48 overflow-y-auto w-full max-w-sm md:w-auto mb-4 md:mb-0 md:col-span-1 md:mr-36">
                    <h3 class="font-bold text-gray-800 mb-2">Fortalezas</h3>
                    @php
                        $fortalezasPresentes =
                            isset($answers['Fortalezas']) && count(array_filter($answers['Fortalezas'])) > 0;
                    @endphp
                    @if ($fortalezasPresentes)
                        <ul class="list-none text-gray-700">
                            @foreach ($answers['Fortalezas'] as $qIndex => $selectedOptions)
                                @if (!empty($selectedOptions))
                                    <li class="font-semibold mt-2 text-sm">
                                        {{ $questions['Fortalezas'][$qIndex]['question'] ?? 'Pregunta Desconocida' }}
                                    </li>
                                    <ul class="list-disc list-inside ml-4 text-xs text-gray-600">
                                        @foreach ($selectedOptions as $option)
                                            <li>{{ $option }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-sm">Aquí se desplegarán las fortalezas del tutorado.</p>
                    @endif
                </div>

                {{-- Nube Superior Derecha: Amenazas --}}
                <div
                    class="p-4 rounded-lg shadow-md bg-white text-left h-48 overflow-y-auto w-full max-w-sm md:w-auto mb-4 md:mb-0 md:col-span-1 md:ml-36">
                    <h3 class="font-bold text-gray-800 mb-2">Amenazas</h3>
                    @php
                        $amenazasPresentes =
                            isset($answers['Amenazas']) && count(array_filter($answers['Amenazas'])) > 0;
                    @endphp
                    @if ($amenazasPresentes)
                        <ul class="list-none text-gray-700">
                            @foreach ($answers['Amenazas'] as $qIndex => $selectedOptions)
                                @if (!empty($selectedOptions))
                                    <li class="font-semibold mt-2 text-sm">
                                        {{ $questions['Amenazas'][$qIndex]['question'] ?? 'Pregunta Desconocida' }}
                                    </li>
                                    <ul class="list-disc list-inside ml-4 text-xs text-gray-600">
                                        @foreach ($selectedOptions as $option)
                                            <li>{{ $option }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-sm">Aquí se desplegarán las amenazas existentes al tutorado.</p>
                    @endif
                </div>

                {{-- Círculo Central FODA para Desktop (visible solo en pantallas medianas y grandes) --}}
                <div
                    class="hidden md:block absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-10 w-64 h-64 md:w-80 md:h-80 bg-teal-600 rounded-full flex flex-col items-center justify-center shadow-xl">
                    <div class="grid grid-cols-2 gap-0 w-full h-full text-white text-center font-bold text-4xl">
                        <div class="flex items-center justify-center relative border-r border-b border-teal-500 p-2">
                            F
                            <span class="absolute bottom-2 text-sm font-normal">Fortalezas</span>
                        </div>
                        <div class="flex items-center justify-center relative border-b border-teal-500 p-2">
                            A
                            <span class="absolute bottom-2 text-sm font-normal">Amenazas</span>
                        </div>
                        <div class="flex items-center justify-center relative border-r border-teal-500 p-2">
                            <span class="absolute top-2 text-sm font-normal">Oportunidades</span>
                            O
                        </div>
                        <div class="flex items-center justify-center relative p-2">
                            <span class="absolute top-2 text-sm font-normal">Debilidades</span>
                            D
                        </div>
                    </div>
                </div>

                {{-- Nube Inferior Izquierda: Oportunidades --}}
                <div
                    class="p-4 rounded-lg shadow-md bg-white text-left h-48 overflow-y-auto w-full max-w-sm md:w-auto mb-4 md:mb-0 md:col-span-1 md:mr-36">
                    <h3 class="font-bold text-gray-800 mb-2">Oportunidades</h3>
                    @php
                        $oportunidadesPresentes =
                            isset($answers['Oportunidades']) && count(array_filter($answers['Oportunidades'])) > 0;
                    @endphp
                    @if ($oportunidadesPresentes)
                        <ul class="list-none text-gray-700">
                            @foreach ($answers['Oportunidades'] as $qIndex => $selectedOptions)
                                @if (!empty($selectedOptions))
                                    <li class="font-semibold mt-2 text-sm">
                                        {{ $questions['Oportunidades'][$qIndex]['question'] ?? 'Pregunta Desconocida' }}
                                    </li>
                                    <ul class="list-disc list-inside ml-4 text-xs text-gray-600">
                                        @foreach ($selectedOptions as $option)
                                            <li>{{ $option }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-sm">Aquí se desplegarán las oportunidades del tutorado.</p>
                    @endif
                </div>

                {{-- Nube Inferior Derecha: Debilidades --}}
                <div
                    class="p-4 rounded-lg shadow-md bg-white text-left h-48 overflow-y-auto w-full max-w-sm md:w-auto md:col-span-1 md:ml-36">
                    <h3 class="font-bold text-gray-800 mb-2">Debilidades</h3>
                    @php
                        $debilidadesPresentes =
                            isset($answers['Debilidades']) && count(array_filter($answers['Debilidades'])) > 0;
                    @endphp
                    @if ($debilidadesPresentes)
                        <ul class="list-none text-gray-700">
                            @foreach ($answers['Debilidades'] as $qIndex => $selectedOptions)
                                @if (!empty($selectedOptions))
                                    <li class="font-semibold mt-2 text-sm">
                                        {{ $questions['Debilidades'][$qIndex]['question'] ?? 'Pregunta Desconocida' }}
                                    </li>
                                    <ul class="list-disc list-inside ml-4 text-xs text-gray-600">
                                        @foreach ($selectedOptions as $option)
                                            <li>{{ $option }}</li>
                                        @endforeach
                                    </ul>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500 text-sm">Aquí se desplegarán las debilidades del tutorado.</p>
                    @endif
                </div>
            </div>

            {{-- Botones Inferiores - Fluyen con el contenido y se centran --}}
            <div class="mt-8 flex space-x-4 justify-center w-full max-w-6xl">
                <button wire:click="terminarFoda"
                    class="px-6 py-2 bg-[#F5A89F] text-white rounded-md hover:bg-red-600 transition duration-200 ease-in-out">
                    Salir
                </button>
            </div>

            {{-- Mensajes flash (opcional) --}}
            @if (session()->has('info'))
                <div class="absolute top-4 right-4 p-3 bg-blue-100 text-blue-700 rounded-md shadow-md">
                    {{ session('info') }}
                </div>
            @endif
        </div>
    @endif
</div>
