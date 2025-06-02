<?php

namespace App\Livewire;

use Livewire\Component;

class TutorActividadesConsultaCard extends Component
{
    public $grupo;
    public $ciclo;
    public function render()
    {
        return view('livewire.tutor-actividades-consulta-card');
    }
}
