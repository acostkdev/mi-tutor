<?php

namespace App\Livewire;

use Livewire\Component;

class LineaVida extends Component
{
    public $reviewing = false;
    public function render()
    {
        return view('livewire.linea-vida');
    }
}
