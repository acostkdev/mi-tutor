<?php

namespace App\Livewire;

use App\Models\Grupo;
use Livewire\Component;

class TutorTomarAsistenciaCard extends Component
{
    public $grupo;

    public function guardar()
{
    if ($this->grupo) {
        return redirect()->route('tutor.asistencia.index', ['grupo' => $this->grupo]);
    }
}

    public function render()
    {
        $grupos = Grupo::all();

        return view('livewire.tutor-tomar-asistencia-card', [
            'grupos' => $grupos
        ]);
    }
}

