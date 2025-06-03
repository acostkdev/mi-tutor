<div class="min-h-screen flex justify-center items-start py-8 px-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-7xl w-full">
        <!-- Columna 1: Carreras recomendadas -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="bg-custom-blue text-white px-4 py-2 rounded-full inline-block mb-4">
                Carreras recomendadas
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                Top 3 carreras para ti:
            </h3>
            <div class="space-y-3">
                <div class="text-gray-700">
                    <strong>1.-</strong> Ingeniería en sistemas computacionales
                </div>
                <div class="text-gray-700">
                    <strong>2.-</strong> Ingeniería en desarrollo de videojuegos
                </div>
                <div class="text-gray-700">
                    <strong>3.-</strong> Licenciatura en administración
                </div>
            </div>
        </div>

        <!-- Columna 2: Resumen de resultados -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="bg-custom-purple text-white px-4 py-2 rounded-full inline-block mb-4">
                Resumen de resultados
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                ¡Aquí están tus resultados!
            </h3>
            <div class="rounded-lg p-4">
                <p class="text-gray-700">
                    "Tus respuestas indican que tienes una gran afinidad con áreas de ingeniería y de tecnología. ¡Explora estas opciones y encuentra tu camino!"
                </p>
            </div>
        </div>

        <!-- Columna 3: Recomendaciones generales -->
        <div class="bg-white rounded-lg shadow p-4">
            <div class="bg-custom-pink text-white px-4 py-2 rounded-full inline-block mb-4">
                Recomendaciones generales
            </div>
            <div class="space-y-3 text-gray-700 text-sm leading-relaxed">
                <p>
                    Las áreas de ingeniería, tecnología y finanzas requieren habilidades analíticas, resolución de problemas y pensamiento lógico. Para destacar, es clave fortalecer matemáticas, programación y análisis de datos en plataformas como Khan Academy o Coursera. Aprender lenguajes como Python o SQL también es fundamental.
                </p>
                <p>
                    Además de las habilidades técnicas, la comunicación y el trabajo en equipo son esenciales. Desarrollar liderazgo, mejorar la explicación de conceptos y fortalecer el inglés técnico facilitarán el crecimiento profesional. Explorar distintas especialidades como ingeniería de software, ciencia de datos o análisis financiero permitirá elegir el camino adecuado.
                </p>
                <p>
                    El aprendizaje continuo es clave en estos campos en constante evolución. Tomar cursos en línea, seguir blogs especializados y aplicar conocimientos en proyectos reales ayudará a mantenerse competitivo. Con esfuerzo y dedicación, es posible construir una carrera exitosa en estas áreas, aprovechando al máximo las oportunidades de crecimiento.
                </p>
                <button onclick="window.location='{{ route('examenv') }}'"
                    class="bg-gray-300 hover:bg-gray-500 text-white px-6 py-2 rounded-md text-sm font-medium transition-colors duration-200">
                    Salir
                </button>
            </div>
        </div>
    </div>

</div>
