<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tutorado;

class SelectorTutoresTutorados extends Component
{
    public string $vistaActual = 'tutores';
    public $tutorados = [];

    public function cambiarVista($vista)
    {
        $this->vistaActual = $vista;

        if ($vista === 'tutorados') {
            $this->tutorados = Tutorado::with('grupo')->get();
        }
    }

    public function render()
    {
        return view('livewire.selector-tutores-tutorados');
    }
}
