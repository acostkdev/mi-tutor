<?php

namespace App\Livewire;

use Livewire\Component;
use Carbon\Carbon;

class TutorTutoradoNecesidadView extends Component
{
    public $alumno;
    public $showModal = false; // Property to control modal visibility


    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }
    
    public function mount()
    {
        // Creamos el objeto Alumno simulado
        $this->alumno = (object) [
            'id' => 1, // Es buena práctica tener un ID, especialmente si se usa para Livewire keys
            'nombre' => 'Saul',
            'apellido_paterno' => 'Romero',
            'apellido_materno' => 'Cruz',
            'fecha_nacimiento' => Carbon::parse('2003-12-23'),
            'genero' => 'Masculino',
            'curp' => 'ROCS031223HMMRLA1',
            'matricula' => '01',
            'tutor_asignado' => 'Aurelio Amaury Coria Ramirez',
            'foto_perfil' => 'saul_romero.png', // O una URL de placeholder como 'https://via.placeholder.com/150'
            'discapacidad' => 'NO',
            'enfermedad' => 'NO',
            'condicion_especial' => 'SI',
            'actividades' => collect([
                (object)[
                    'numero' => '01',
                    'nombre' => 'Comprensión Lectora',
                    'estado' => 'Completada', // Valores esperados: 'Completada', 'En curso', 'Sin comenzar'
                ],
                (object)[
                    'numero' => '02',
                    'nombre' => 'FODA',
                    'estado' => 'En curso',
                ],
                (object)[
                    'numero' => '03',
                    'nombre' => 'Encuesta',
                    'estado' => 'Sin comenzar',
                ],
                (object)[
                    'numero' => '04',
                    'nombre' => 'Examen de Diagnóstico',
                    'estado' => 'Completada',
                ],
                (object)[
                    'numero' => '05',
                    'nombre' => 'Taller de Habilidades',
                    'estado' => 'En curso',
                ],
                (object)[
                    'numero' => '06',
                    'nombre' => 'Reunión Individual',
                    'estado' => 'Sin comenzar',
                ],
                (object)[
                    'numero' => '07',
                    'nombre' => 'Proyecto Integrador',
                    'estado' => 'Completada',
                ],
            ]),
        ];

        // Adjuntamos las actividades directamente al objeto $this->alumno
        // Esto simula cómo una relación de Eloquent cargaría las actividades en el modelo.
    }
    public function render()
    {
        return view('livewire.tutor-tutorado-necesidad-view');
    }
}
