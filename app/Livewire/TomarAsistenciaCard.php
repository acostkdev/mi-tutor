<?php

namespace App\Livewire;
use App\Models\Grupo;

use Livewire\Component;

class TomarAsistenciaCard extends Component
{
    public $grupo;

    public function render()
    {
        $grupos = Grupo::all();
    return view('livewire.tomar-asistencia-card', [
        'grupos' => $grupos
    ]);
    }
}
