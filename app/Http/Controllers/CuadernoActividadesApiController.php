<?php

namespace App\Http\Controllers; // El namespace estándar de tus controladores

use App\Http\Controllers\Controller; // Importa el controlador base de Laravel
use App\Models\Tutorado;
use App\Models\Foda;
use App\Models\Lectura;
use App\Models\Vida;
use Illuminate\Http\Request; // Importa Request para inyección de dependencias si es necesario

class CuadernoActividadesApiController extends Controller
{
    /**
     * Obtiene los datos del tutorado y el estado de sus actividades.
     *
     * @param int $tutoradoId El ID del tutorado.
     * @return \Illuminate\Http\JsonResponse
     */
    public function getActividadesPorTutorado($tutoradoId)
    {
        // 1. Encontrar al tutorado por su idCuentaTutorado (asumiendo que este es el ID que usas en React)
        // Si tu modelo Tutorado usa 'id' como primary key, entonces sería Tutorado::find($tutoradoId);
        // Si 'idCuentaTutorado' es la primary key, asegúrate de que esté configurada como tal en tu modelo Tutorado.
        // O si 'idCuentaTutorado' es una columna normal, búscalo con where:
        $tutorado = Tutorado::where('idCuentaTutorado', $tutoradoId)->first();

        // Si no se encuentra el tutorado, devuelve un error 404
        if (!$tutorado) {
            return response()->json(['message' => 'Tutorado no encontrado.'], 404);
        }

        // Obtener el estado de cada actividad utilizando la misma lógica de tu Livewire
        $estadoFoda = $this->verificarEstadoFoda($tutorado->idCuentaTutorado);
        $estadoVida = $this->verificarEstadoVida($tutorado->idCuentaTutorado);
        $estadoLectura = $this->verificarEstadoLectura($tutorado->idCuentaTutorado);
        // Agrega aquí cualquier otra actividad que tengas, como Examen Vocacional

        // Estructura de las actividades a devolver (similar a cómo las tienes en Livewire)
        $actividades = [
            [
                'key' => 'foda',
                'id' => 1, // Añadimos un ID para que React pueda usarlo como 'key'
                'nombre' => 'Análisis FODA',
                'descripcion' => 'El Análisis FODA (Fortalezas, Oportunidades, Debilidades y Amenazas) es una herramienta de autoconocimiento que ayuda a evaluar la situación personal de un estudiante. Se utiliza para identificar puntos fuertes y áreas de mejora.',
                'ruta' => '/analisis-fodae', // Ruta del frontend React
                'estado' => $estadoFoda['estado'],
                'texto_boton' => $estadoFoda['texto_boton'],
                'porcentaje' => $estadoFoda['porcentaje']
            ],
            [
                'key' => 'vida',
                'id' => 2,
                'nombre' => 'Línea de vida',
                'descripcion' => 'La Línea de Vida ayuda a visualizar momentos importantes de la vida, tanto positivos como desafiantes. Sirve para proyectar metas y aprendizajes clave.',
                'ruta' => '/linea-vida', // Ruta del frontend React
                'estado' => $estadoVida['estado'],
                'texto_boton' => $estadoVida['texto_boton'],
                'porcentaje' => $estadoVida['porcentaje']
            ],
            [
                'key' => 'lectura',
                'id' => 3,
                'nombre' => 'Comprensión lectora',
                'descripcion' => 'La Comprensión Lectora es la habilidad de leer, interpretar y analizar un texto para entender su significado. Permite captar ideas principales y reflexionar sobre el contenido.',
                'ruta' => '/comprension-lectora', // Ruta del frontend React
                'estado' => $estadoLectura['estado'],
                'texto_boton' => $estadoLectura['texto_boton'],
                'porcentaje' => $estadoLectura['porcentaje']
            ],
            // Asumiendo que también tienes un Examen Vocacional, deberías añadir su lógica aquí
            // Por ejemplo, si tienes un modelo 'ExamenVocacional' o similar
            /*
            [
                'key' => 'vocacional',
                'id' => 4,
                'nombre' => 'Examen Vocacional',
                'descripcion' => 'Este examen te ayudará a identificar tus aptitudes e intereses para guiarte en tu elección de carrera.',
                'ruta' => '/examen-vocacional', // Ruta del frontend React
                'estado' => $this->verificarEstadoVocacional($tutorado->idCuentaTutorado)['estado'],
                'texto_boton' => $this->verificarEstadoVocacional($tutorado->idCuentaTutorado)['texto_boton'],
                'porcentaje' => $this->verificarEstadoVocacional($tutorado->idCuentaTutorado)['porcentaje']
            ]
            */
        ];

        // Calcular el progreso general de las actividades.
        // Usamos array_filter en lugar de collect()->where() porque 'actividades' es un array plano aquí.
        $completadas = count(array_filter($actividades, fn($act) => $act['estado'] === 'completada'));
        $total = count($actividades);
        $porcentajeGeneral = $total > 0 ? round(($completadas / $total) * 100) : 0;

        $progresoGeneral = [
            'completadas' => $completadas,
            'total' => $total,
            'porcentaje' => $porcentajeGeneral
        ];

        // Devuelve la respuesta JSON con los datos del tutorado, las actividades y el progreso general
        return response()->json([
            // Selecciona solo los campos de tutorado que realmente necesitas en el frontend
            'tutorado' => [
                'id' => $tutorado->id, // El ID de la PK de la tabla
                'idCuentaTutorado' => $tutorado->idCuentaTutorado, // El ID que usas para relacionar
                'nombres' => $tutorado->nombres,
                // Agrega aquí cualquier otro campo de Tutorado que necesites en el frontend
            ],
            'actividades' => $actividades,
            'progreso_general' => $progresoGeneral,
        ]);
    }

    /**
     * Lógica para verificar el estado de la actividad FODA.
     * Copiado directamente de tu componente Livewire.
     */
    private function verificarEstadoFoda($idCuentaTutorado)
    {
        $foda = Foda::where('idCuentaTutorado', $idCuentaTutorado)->first();

        if (!$foda) {
            return [
                'estado' => 'no_iniciada',
                'texto_boton' => 'Iniciar actividad',
                'completada' => false,
                'porcentaje' => 0
            ];
        }

        $campos = ['fortaleza', 'debilidad', 'oportunidad', 'amenazas'];
        $camposCompletos = 0;

        foreach ($campos as $campo) {
            if (!empty($foda->$campo)) {
                $camposCompletos++;
            }
        }

        $porcentaje = round(($camposCompletos / count($campos)) * 100);

        if ($camposCompletos === count($campos)) {
            return [
                'estado' => 'completada',
                'texto_boton' => 'Volver a realizar',
                'completada' => true,
                'porcentaje' => 100
            ];
        } else if ($camposCompletos > 0) {
            return [
                'estado' => 'en_progreso',
                'texto_boton' => 'Continuar actividad',
                'completada' => false,
                'porcentaje' => $porcentaje
            ];
        } else {
            return [
                'estado' => 'en_progreso',
                'texto_boton' => 'Continuar actividad',
                'completada' => false,
                'porcentaje' => 10 // Mínimo por haber iniciado (si se considera que existe el registro)
            ];
        }
    }

    /**
     * Lógica para verificar el estado de la actividad Línea de Vida.
     * Copiado directamente de tu componente Livewire.
     */
    private function verificarEstadoVida($idCuentaTutorado)
    {
        $vida = Vida::where('idCuentaTutorado', $idCuentaTutorado)->first();

        if (!$vida) {
            return [
                'estado' => 'no_iniciada',
                'texto_boton' => 'Iniciar actividad',
                'completada' => false,
                'porcentaje' => 0
            ];
        }

        $hitos = [
            ['hito' => 'hitoUno', 'fecha' => 'fechaHitoUno'],
            ['hito' => 'hitoDos', 'fecha' => 'fechaHitoDos'],
            ['hito' => 'hitoTres', 'fecha' => 'fechaHitoTres'],
            ['hito' => 'hitoCuatro', 'fecha' => 'fechaHitoCuatro'],
            ['hito' => 'hitoCinco', 'fecha' => 'fechaHitoCinco']
        ];

        $hitosCompletos = 0;
        foreach ($hitos as $hitoData) {
            if (!empty($vida->{$hitoData['hito']}) && !empty($vida->{$hitoData['fecha']})) {
                $hitosCompletos++;
            }
        }

        $porcentaje = round(($hitosCompletos / count($hitos)) * 100);

        if ($hitosCompletos >= 3) { // Consideramos completa con 3+ hitos
            return [
                'estado' => 'completada',
                'texto_boton' => 'Volver a realizar',
                'completada' => true,
                'porcentaje' => 100
            ];
        } else if ($hitosCompletos > 0) {
            return [
                'estado' => 'en_progreso',
                'texto_boton' => 'Continuar actividad',
                'completada' => false,
                'porcentaje' => max($porcentaje, 20) // Mínimo 20%
            ];
        } else {
            return [
                'estado' => 'en_progreso',
                'texto_boton' => 'Continuar actividad',
                'completada' => false,
                'porcentaje' => 10 // Mínimo por haber iniciado
            ];
        }
    }

    /**
     * Lógica para verificar el estado de la actividad Comprensión Lectora.
     * Copiado directamente de tu componente Livewire.
     */
    private function verificarEstadoLectura($idCuentaTutorado)
    {
        $lectura = Lectura::where('idCuentaTutorado', $idCuentaTutorado)->first();

        if (!$lectura) {
            return [
                'estado' => 'no_iniciada',
                'texto_boton' => 'Iniciar actividad',
                'completada' => false,
                'porcentaje' => 0
            ];
        }

        // Si existe y tiene un nivel de comprensión registrado, está completa
        if (!empty($lectura->nivelComprensionLectora)) {
            return [
                'estado' => 'completada',
                'texto_boton' => 'Volver a realizar',
                'completada' => true,
                'porcentaje' => 100
            ];
        } else {
            return [
                'estado' => 'en_progreso',
                'texto_boton' => 'Continuar actividad',
                'completada' => false,
                'porcentaje' => 50 // En progreso
            ];
        }
    }

    // Si tienes un examen vocacional, deberías añadir una función similar
    /*
    private function verificarEstadoVocacional($idCuentaTutorado) {
        // Lógica para verificar el estado del examen vocacional
        // Ejemplo:
        $examen = ExamenVocacional::where('idCuentaTutorado', $idCuentaTutorado)->first();
        if (!$examen) {
            return [
                'estado' => 'no_iniciada',
                'texto_boton' => 'Iniciar examen',
                'completada' => false,
                'porcentaje' => 0
            ];
        }
        // Asumiendo que el examen vocacional se considera completo si tiene resultados
        if (!empty($examen->resultados)) { // O alguna lógica de campos completados
            return [
                'estado' => 'completada',
                'texto_boton' => 'Ver resultados',
                'completada' => true,
                'porcentaje' => 100
            ];
        } else {
            return [
                'estado' => 'en_progreso',
                'texto_boton' => 'Continuar examen',
                'completada' => false,
                'porcentaje' => 50
            ];
        }
    }
    */
}
