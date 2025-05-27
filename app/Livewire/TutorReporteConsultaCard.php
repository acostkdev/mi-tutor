<?php

namespace App\Livewire;

use Livewire\Component;

class TutorReporteConsultaCard extends Component
{
    public $grupo;
    public $ciclo;
    public function render()
    {
        return view('livewire.tutor-reporte-consulta-card');
    }
}
