<?php

namespace App\Livewire;

use Livewire\Component;

class CitasTutorados extends Component
{
    public $mesActual;

    public function mount()
    {
        $this->mesActual = now()->format('F');
    }

    public function mesAnterior()
    {
        $fecha = \Carbon\Carbon::parse("01 " . $this->mesActual . " " . date('Y'))->subMonth();
        $this->mesActual = $fecha->format('F');
    }

    public function mesSiguiente()
    {
        $fecha = \Carbon\Carbon::parse("01 " . $this->mesActual . " " . date('Y'))->addMonth();
        $this->mesActual = $fecha->format('F');
    }

    public function render()
    {
        return view('livewire.citas-tutorados');
    }
}
