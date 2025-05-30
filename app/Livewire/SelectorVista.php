<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tutor;
use App\Models\Tutorado;

class SelectorVista extends Component
{
    public $vistaActual = 'tutores';

    public function cambiarVista($vista)
    {
        $this->vistaActual = $vista;
    }

    public function render()
    {
        $datos = $this->vistaActual === 'tutores'
            ? Tutor::with('grupo')->get()
            : Tutorado::with('grupo')->get();

        return view('livewire.selector-vista', [
            'datos' => $datos,
        ]);
    }
}
