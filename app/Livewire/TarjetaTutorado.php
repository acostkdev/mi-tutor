<?php

namespace App\Livewire;

use Livewire\Component;

class TarjetaTutorado extends Component
{
    public $responsable;
    public $estado;
    public $carrera;
    public $grupo;

    public function render()
    {
        return view('livewire.tarjeta-tutorado');
    }
}
