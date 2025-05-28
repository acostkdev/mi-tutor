<?php

namespace App\Livewire;

use App\Models\Grupo;
use Livewire\Component;

class TutorTomarAsistenciaCard extends Component
{
    public $grupo;

    public function render()
    {
        $grupos = Grupo::all();

        return view('livewire.tutor-tomar-asistencia-card', [
            'grupos' => $grupos
        ]);
    }
}
