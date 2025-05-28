<?php

namespace App\Livewire;

use Livewire\Component;

class TutorDatosGeneralesCard extends Component
{
    public $name = "Ramon Ramirez Ambriz";
    public $rfc = "0112121214234";
    public $groups = ["A", "C"];


    public function render()
    {
        return view('livewire.tutor-datos-generales-card');
    }
}
