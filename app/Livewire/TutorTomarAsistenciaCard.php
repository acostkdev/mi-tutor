<?php

namespace App\Livewire;

use App\Models\Grupo;
use App\Models\Tutor;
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
        $curp = session('curp');
        $tutor = Tutor::where('curp', $curp)->first();

        $grupos = $tutor ? Grupo::where('idCuentaTutor', $tutor->idCuentaTutor)->get() : collect();

        return view('livewire.tutor-tomar-asistencia-card', [
            'grupos' => $grupos
        ]);
    }
}


