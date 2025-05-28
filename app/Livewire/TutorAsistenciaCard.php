<?php

namespace App\Livewire;

use Livewire\Component;

class TutorAsistenciaCard extends Component
{
    public $nombre;
    public $carrera;
    public $estadoAsistencia;

    public function mount($nombre='Pedro Juarez Custodio', $carrera="Ing. Sistemas Computacionales", $estadoAsistencia = false)
    {
        // Inicia las propiedades con valores por defecto o desde los parámetros
        $this->nombre = $nombre;
        $this->carrera = $carrera;
        if ($estadoAsistencia) {
            $this->estadoAsistencia = 'Asistió';
        } else {
            $this->estadoAsistencia = 'No asistió';
        }
    }

    public function cambiarEstadoAsistencia()
    {
        // Cambia el estado de asistencia
        if ($this->estadoAsistencia === 'No asistió') {
            $this->estadoAsistencia = 'Asistió';
        } elseif ($this->estadoAsistencia === 'Asistió') {
            $this->estadoAsistencia = 'No asistió';
        }
    }
    public function render()
    {
        return view('livewire.tutor-asistencia-card');
    }
}
