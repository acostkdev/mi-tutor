<?php

namespace App\Livewire;

use Livewire\Component;

class TutorReportesResultadoView extends Component
{
    public $grupo='Grupo A';
    public $cicloEscolar= 'Ene - Jun 2025';
    public $sesiones = 30;
    public $promAsistencia = 85.0;
    public $atenciones = 10;
    public function render()
    {
        return view('livewire.tutor-reportes-resultado-view');
    }
}
