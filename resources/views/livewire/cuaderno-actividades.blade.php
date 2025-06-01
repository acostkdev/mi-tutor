@extends('layouts.template-estudiante')

@section('content')
<div class="min-h-screen py-8 px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">¡Hola Saul, aquí están tus actividades!</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-7xl mx-auto">
        <!-- Actividad 1 -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="bg-[#86A0FE] text-white px-4 py-2 rounded-full inline-block mb-4">
                Análisis FODA
            </div>
            <p class="text-gray-700 mb-6">
                El Análisis FODA (Fortalezas, Oportunidades, Debilidades y Amenazas) es una herramienta de autoconocimiento que ayuda a evaluar la situación personal de un estudiante. Se utiliza para identificar puntos fuertes y áreas de mejora.
            </p>
            <div class="flex justify-between">
                <button onclick="window.location='{{ route('analisisfodae') }}'" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm">Volver a realizar</button>
                <button class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm">Resultados</button>
            </div>
        </div>

        <!-- Actividad 2 -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="bg-[#86A0FE] text-white px-4 py-2 rounded-full inline-block mb-4">
                Línea de vida
            </div>
            <p class="text-gray-700 mb-6">
                La Línea de Vida ayuda a visualizar momentos importantes de la vida, tanto positivos como desafiantes. Sirve para proyectar metas y aprendizajes clave.
            </p>
            <div class="flex justify-end">
                <button onclick="window.location='{{ route('lineavida') }}'" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm">Continuar actividad</button>
            </div>
        </div>

        <!-- Actividad 3 -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="bg-[#86A0FE] text-white px-4 py-2 rounded-full inline-block mb-4">
                Comprensión lectora
            </div>
            <p class="text-gray-700 mb-6">
                La Comprensión Lectora es la habilidad de leer, interpretar y analizar un texto para entender su significado. Permite captar ideas principales y reflexionar sobre el contenido.
            </p>
            <div class="flex justify-end">
                <button onclick="window.location='{{ route('comprensionlectorae') }}'" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm">Iniciar actividad</button>
            </div>
        </div>

        <!-- Actividades 4 a 6 (ejemplo) -->
        {{--
            @for ($i = 4; $i <= 6; $i++)
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="bg-[#86A0FE] text-white px-4 py-2 rounded-full inline-block mb-4">
                        Actividad {{ $i }}
                    </div>
                    <p class="text-gray-700 mb-6">
                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Se utiliza para pruebas de diseño.
                    </p>
                    <div class="flex justify-end">
                        <button class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-3 py-1 rounded text-sm">Iniciar actividad</button>
                    </div>
                </div>
            @endfor
        --}}

    </div>
</div>
@endsection
