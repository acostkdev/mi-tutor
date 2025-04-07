<?php

namespace App\Livewire;

use Livewire\Component;

class TomarAsistenciaCard extends Component
{
    public $grupo;

    public function render()
    {
        return view('livewire.tomar-asistencia-card');
    }
}
