<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Foda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Tutorado;


class AnalisisFodae extends Component
{
    public $fodaCompleted = false; // Bandera para controlar la vista final del FODA
    public $idCuentaTutorado; // ID del tutorado (puede venir de la sesión o ser pasado como parámetro)
    
    // Define las secciones del análisis FODA en el orden en que aparecerán
    public $sections = ['Fortalezas', 'Oportunidades', 'Debilidades', 'Amenazas'];

    // Índice de la sección actual que se está mostrando
    public $currentSectionIndex = 0;

    // Array para almacenar las respuestas del usuario
    public $answers = [];

    // Definición de las preguntas y sus posibles respuestas para selección múltiple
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
     * El método mount se ejecuta una vez cuando el componente es inicializado
     */
     public function mount()
    {
        $curp = session('curp');

        if (!$curp) abort(403, 'No tienes una sesión activa.');

        $tutorado = Tutorado::where('curp', $curp)->first();

        if (!$tutorado) abort(403, 'No tienes un tutorado asociado.');

        // Corregido: usar el campo correcto de la base de datos
        $this->idCuentaTutorado = $tutorado->idCuentaTutorado ?? $tutorado->idCuenta;
    }

    /**
     * El método render es llamado en cada actualización del ciclo de vida de Livewire
     */
    public function render()
    {
        $currentSectionName = $this->sections[$this->currentSectionIndex];
        $currentQuestions = $this->questions[$currentSectionName];
        $totalSections = count($this->sections);

        return view('livewire.analisis-fodae', [
            'currentSectionName' => $currentSectionName,
            'currentQuestions' => $currentQuestions,
            'totalSections' => $totalSections,
        ]);
    }

    /**
     * Avanzar a la siguiente sección
     */
    public function nextPage()
    {
        if ($this->currentSectionIndex < count($this->sections) - 1) {
            $this->currentSectionIndex++;
        }
    }

    /**
     * Regresar a la sección anterior
     */
    public function previousPage()
    {
        if ($this->currentSectionIndex > 0) {
            $this->currentSectionIndex--;
        }
    }

    /**
     * Método para procesar y guardar las respuestas del análisis FODA
     */
    public function terminarFoda()
    {
        try {
            // Guardar las respuestas en la base de datos
            $this->guardarFoda();
            
            // Mostrar mensaje de éxito
            session()->flash('info', 'Análisis FODA guardado exitosamente.');
            
            // Cambiar a la vista de resultados
            $this->fodaCompleted = true;
            
            // Agregar dispatch para debugging
            $this->dispatch('foda-completado');
            
        } catch (\Exception $e) {
            // Log del error para debugging
            Log::error('Error al guardar FODA: ' . $e->getMessage());
            
            // Mostrar mensaje de error al usuario
            session()->flash('error', 'Hubo un error al guardar el análisis. Por favor, inténtalo nuevamente.');
            
            // Debugging adicional
            dd('Error:', $e->getMessage(), 'Respuestas:', $this->answers);
        }
    }

    /**
     * Método separado para salir/redirigir
     */
    public function salirDelFoda()
    {
        return redirect()->route('cuaderno.actividades');
    }

    /**
     * Guardar las respuestas en la base de datos
     */
    private function guardarFoda()
{
    // Procesar las respuestas para cada sección
    $fortalezas = $this->procesarRespuestas('Fortalezas');
    $oportunidades = $this->procesarRespuestas('Oportunidades');
    $debilidades = $this->procesarRespuestas('Debilidades');
    $amenazas = $this->procesarRespuestas('Amenazas');

    // Buscar si ya existe un registro para este tutorado
    $fodaExistente = Foda::where('idCuentaTutorado', $this->idCuentaTutorado)->first();

    if ($fodaExistente) {
        // Actualizar el registro existente
        $fodaExistente->update([
            'fortaleza' => $fortalezas,
            'oportunidad' => $oportunidades,
            'debilidad' => $debilidades,
            'amenazas' => $amenazas,
        ]);
    } else {
        // Crear un nuevo registro si no existe
        Foda::create([
            'fortaleza' => $fortalezas,
            'oportunidad' => $oportunidades,
            'debilidad' => $debilidades,
            'amenazas' => $amenazas,
            'idCuentaTutorado' => $this->idCuentaTutorado
        ]);
    }
}

    /**
     * Procesar las respuestas de una sección específica
     */
    private function procesarRespuestas($seccion)
    {
        $respuestas = [];
        
        if (isset($this->answers[$seccion])) {
            foreach ($this->answers[$seccion] as $preguntaIndex => $opciones) {
                if (!empty($opciones)) {
                    $pregunta = $this->questions[$seccion][$preguntaIndex]['question'];
                    $respuestas[] = $pregunta . ': ' . implode(', ', $opciones);
                }
            }
        }
        
        return implode(' | ', $respuestas);
    }

    /**
     * Reiniciar el formulario para un nuevo análisis
     */
    public function salir()
    {
        $this->fodaCompleted = false;
        $this->currentSectionIndex = 0;
        $this->answers = [];
        $this->mount($this->idCuentaTutorado); // Re-inicializar respuestas
    }

    /**
     * Método para obtener un resumen de las respuestas (útil para debugging)
     */
    public function getResumenRespuestas()
    {
        $resumen = [];
        
        foreach ($this->sections as $seccion) {
            $resumen[$seccion] = $this->procesarRespuestas($seccion);
        }
        
        return $resumen;
    }

    /**
     * Validar que al menos una opción esté seleccionada por sección
     */
    public function validarSeccionActual()
    {
        $seccionActual = $this->sections[$this->currentSectionIndex];
        $tieneRespuestas = false;
        
        if (isset($this->answers[$seccionActual])) {
            foreach ($this->answers[$seccionActual] as $respuesta) {
                if (!empty($respuesta)) {
                    $tieneRespuestas = true;
                    break;
                }
            }
        }
        
        if (!$tieneRespuestas) {
            session()->flash('warning', 'Por favor selecciona al menos una opción antes de continuar.');
            return false;
        }
        
        return true;
    }
}