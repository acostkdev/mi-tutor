<?php

namespace App\Livewire;

use Livewire\Component;
// Si estás usando Str::slug en tu vista para los IDs de los checkboxes,
// asegúrate de que Illuminate\Support\Str esté disponible.
// Laravel lo incluye por defecto, pero si estás fuera de un contexto típico de Blade,
// a veces es útil saberlo.
// use Illuminate\Support\Str;

class AnalisisFodaIndex extends Component
{
    public $reviewing = false; // Bandera para controlar la vista de revisión del FODA
    public $fodaCompleted = false; // Bandera para controlar la vista final del FODA
    // Define las secciones del análisis FODA en el orden en que aparecerán
    public $sections = ['Fortalezas', 'Oportunidades', 'Debilidades', 'Amenazas'];

    // Índice de la sección actual que se está mostrando (0 = Fortalezas, 1 = Oportunidades, etc.)
    public $currentSectionIndex = 0;

    // Array para almacenar las respuestas del usuario.
    // La estructura será: $answers['NombreDeSeccion'][indice_pregunta_en_esa_seccion] = ['opcion_seleccionada_1', 'opcion_seleccionada_2'];
    public $answers = [];

    // Definición de las preguntas y sus posibles respuestas para selección múltiple.
    // Cada sección contiene un array de preguntas, y cada pregunta es un array asociativo
    // con la 'question' (la pregunta en sí) y 'options' (un array de posibles respuestas).
    public $questions = [
        'Fortalezas' => [
            [
                'question' => '¿Cuáles son tus habilidades más fuertes?',
                'options' => [
                    'Comunicación efectiva',
                    'Resolución de problemas',
                    'Creatividad',
                    'Liderazgo',
                    'Pensamiento crítico',
                    'Disciplina',
                    'Trabajo en equipo',
                    'Adaptabilidad',
                    'Organización',
                    'Empatía',
                ]
            ],
            [
                'question' => '¿Qué cosas se te facilitan en la escuela?',
                'options' => [
                    'Matemáticas',
                    'Ciencias',
                    'Literatura',
                    'Idiomas',
                    'Educación física',
                    'Artes',
                    'Historia',
                    'Tecnología',
                    'Debate',
                    'Investigación',
                ]
            ],
            [
                'question' => '¿Qué te diferencia de los demás estudiantes?',
                'options' => [
                    'Pensamiento innovador',
                    'Perseverancia',
                    'Curiosidad insaciable',
                    'Habilidad para escuchar',
                    'Autodidacta',
                    'Capacidad de motivar a otros',
                    'Rapidez para aprender',
                    'Sentido del humor',
                    'Originalidad',
                    'Conocimiento especializado',
                ]
            ],
            [
                'question' => '¿Cuáles son tus logros más importantes?',
                'options' => [
                    'Buenas calificaciones constantes',
                    'Ganar un concurso o premio',
                    'Superar un gran desafío académico',
                    'Aprender un nuevo idioma o habilidad',
                    'Ser parte de un equipo deportivo o club exitoso',
                    'Voluntariado o servicio comunitario',
                    'Desarrollar un proyecto personal',
                    'Mejorar en una materia difícil',
                    'Ser mentor/a de otros',
                    'Obtener una beca o reconocimiento',
                ]
            ],
        ],
        'Oportunidades' => [
            [
                'question' => '¿Qué recursos o apoyo tienes disponibles?',
                'options' => [
                    'Acceso a buena biblioteca',
                    'Internet de alta velocidad',
                    'Apoyo familiar/tutores',
                    'Becas o ayudas financieras',
                    'Programas de tutorías',
                    'Tecnología educativa',
                    'Conexiones con profesionales',
                    'Eventos o talleres gratuitos',
                    'Mentores',
                    'Tiempo libre para estudiar',
                ]
            ],
            [
                'question' => '¿Qué nuevas habilidades podrías aprender?',
                'options' => [
                    'Programación',
                    'Diseño gráfico',
                    'Edición de video',
                    'Hablar en público',
                    'Gestión de proyectos',
                    'Análisis de datos',
                    'Marketing digital',
                    'Un nuevo idioma',
                    'Primeros auxilios',
                    'Habilidades artísticas',
                ]
            ],
            [
                'question' => '¿Hay personas que puedan ayudarte a crecer?',
                'options' => [
                    'Profesores inspiradores',
                    'Compañeros de estudio motivados',
                    'Familiares con experiencia',
                    'Amigos con diferentes perspectivas',
                    'Mentores o consejeros',
                    'Expertos en mi campo de interés',
                    'Comunidad online de aprendizaje',
                    'Grupos de estudio',
                    'Personas de diferentes culturas',
                    'Voluntarios',
                ]
            ],
            [
                'question' => '¿Qué tendencias actuales te benefician?',
                'options' => [
                    'Mayor acceso a cursos online',
                    'Demanda creciente en mi área de estudio',
                    'Tecnología emergente',
                    'Globalización',
                    'Sostenibilidad y conciencia ambiental',
                    'Trabajo remoto',
                    'Inteligencia Artificial',
                    'Economía colaborativa',
                    'Salud y bienestar',
                    'Diversidad e inclusión',
                ]
            ],
        ],
        'Debilidades' => [
            [
                'question' => '¿Qué áreas te resultan difíciles en el estudio?',
                'options' => [
                    'Matemáticas avanzadas',
                    'Escritura académica',
                    'Concentración',
                    'Gestión del tiempo',
                    'Memorización',
                    'Presentaciones orales',
                    'Resolver problemas complejos',
                    'Trabajo en grupo',
                    'Investigación',
                    'Análisis crítico',
                ]
            ],
            [
                'question' => '¿Qué hábitos te impiden avanzar?',
                'options' => [
                    'Procrastinación',
                    'Distracción (redes sociales, juegos)',
                    'Falta de sueño',
                    'Dieta poco saludable',
                    'No hacer ejercicio',
                    'Exceso de perfeccionismo',
                    'Miedo al fracaso',
                    'Falta de planificación',
                    'Autocrítica excesiva',
                    'No pedir ayuda',
                ]
            ],
            [
                'question' => '¿Qué cosas podrías mejorar de ti mismo/a?',
                'options' => [
                    'Autoconfianza',
                    'Disciplina',
                    'Paciencia',
                    'Control emocional',
                    'Resiliencia',
                    'Habilidad para negociar',
                    'Toma de decisiones',
                    'Escucha activa',
                    'Empatía',
                    'Creatividad',
                ]
            ],
            [
                'question' => '¿Qué críticas has recibido sobre tu desempeño?',
                'options' => [
                    'Falta de participación',
                    'Descuidos en los detalles',
                    'Problemas de puntualidad',
                    'Dificultad para trabajar en equipo',
                    'Ser demasiado callado/a',
                    'Ser demasiado dominante',
                    'Falta de iniciativa',
                    'No pedir ayuda a tiempo',
                    'Entrega tardía de trabajos',
                    'Falta de seguimiento',
                ]
            ],
        ],
        'Amenazas' => [
            [
                'question' => '¿Qué obstáculos externos enfrentas en tus estudios?',
                'options' => [
                    'Carga académica pesada',
                    'Presión de exámenes',
                    'Distracciones familiares/sociales',
                    'Problemas de salud',
                    'Recursos limitados',
                    'Falta de motivación en el entorno',
                    'Cambios en los planes de estudio',
                    'Competencia académica alta',
                    'Problemas económicos',
                    'Ruido o ambiente poco propicio para estudiar',
                ]
            ],
            [
                'question' => '¿Qué situaciones te causan estrés o distracción?',
                'options' => [
                    'Exámenes finales',
                    'Proyectos en grupo',
                    'Conflictos interpersonales',
                    'Presión por resultados',
                    'Cambios inesperados',
                    'Problemas tecnológicos',
                    'Eventos sociales',
                    'Expectativas de otros',
                    'Incertidumbre sobre el futuro',
                    'Multitarea',
                ]
            ],
            [
                'question' => '¿Hay alguna competencia o presión que te afecte?',
                'options' => [
                    'Competencia con compañeros',
                    'Presión por entrar a cierta universidad/carrera',
                    'Expectativas familiares altas',
                    'Presión de la sociedad',
                    'Comparación con otros',
                    'Necesidad de una beca',
                    'Mercado laboral competitivo',
                    'Estándares académicos exigentes',
                    'Presión por ser "el mejor"',
                    'Tiempo limitado',
                ]
            ],
            [
                'question' => '¿Qué riesgos podrían afectar tus metas?',
                'options' => [
                    'Enfermedad o lesión',
                    'Problemas financieros',
                    'Desinterés por el estudio',
                    'Cambio de carrera/intereses',
                    'Fracaso en un examen importante',
                    'Pérdida de un mentor/apoyo',
                    'Desastres naturales',
                    'Problemas tecnológicos',
                    'Pérdida de motivación',
                    'Conflictos personales',
                ]
            ],
        ],
    ];

    /**
     * El método mount se ejecuta una vez cuando el componente es inicializado.
     * Aquí inicializamos el array $answers para cada pregunta y sección,
     * preparándolo para almacenar selecciones múltiples.
     */
    public function mount()
    {
        foreach ($this->questions as $sectionName => $qList) {
            foreach ($qList as $index => $qData) {
                // Inicializamos cada respuesta como un array vacío,
                // ya que esperamos múltiples selecciones (checkboxes).
                $this->answers[$sectionName][$index] = [];
            }
        }
    }

    /**
     * El método render es llamado en cada actualización del ciclo de vida de Livewire.
     * Es responsable de pasar los datos a la vista de Blade.
     */
    public function render()
    {
        // Obtiene el nombre de la sección actual (ej. 'Fortalezas')
        $currentSectionName = $this->sections[$this->currentSectionIndex];
        // Obtiene las preguntas específicas para la sección actual
        $currentQuestions = $this->questions[$currentSectionName];
        // Calcula el número total de secciones para la paginación (ej. 4)
        $totalSections = count($this->sections);

        // Retorna la vista del componente, pasándole las variables necesarias
        return view('livewire.analisis-foda-index', [
            'currentSectionName' => $currentSectionName,
            'currentQuestions' => $currentQuestions,
            'totalSections' => $totalSections,
        ]);
    }

    /**
     * Método para avanzar a la siguiente sección del análisis FODA.
     * Incrementa el índice de la sección actual, si no es la última.
     */
    public function nextPage()
    {
        if ($this->currentSectionIndex < count($this->sections) - 1) {
            $this->currentSectionIndex++;
        }
    }

    /**
     * Método para regresar a la sección anterior del análisis FODA.
     * Decrementa el índice de la sección actual, si no es la primera.
     */
    public function previousPage()
    {
        if ($this->currentSectionIndex > 0) {
            $this->currentSectionIndex--;
        }
    }

    /**
     * Método final para procesar y/o guardar las respuestas del análisis FODA.
     * Este método se llama cuando el usuario hace clic en "Enviar" en la última sección.
     */
    public function terminarFoda()
    {
        $this->fodaCompleted = true;
    }

    public function salir()
    {
        $this->fodaCompleted = false; // Por ejemplo, volver al inicio del formulario
        $this->currentSectionIndex = 0;
        $this->answers = []; // Limpiar respuestas para un nuevo intento
        $this->mount(); // Re-inicializar respuestas
        // return redirect()->to('/'); // O redirigir a una ruta
    }
}
