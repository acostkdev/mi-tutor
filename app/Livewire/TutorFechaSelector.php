<?php

namespace App\Livewire;

use Livewire\Component;

class TutorFechaSelector extends Component
{
    public $fechas = [];
    public $fechaSeleccionada = '';

    public function mount()
    {
        // Aquí puedes agregar las fechas dinámicamente, no se si en bd esté definido ese pedo
        $this->fechas = [
            '24 - febrero', '3 - marzo', '10 - marzo', '17 - marzo',
            '24 - marzo', '31 - marzo', '7 - abril', '14 - abril',
            '24 - febrero', '3 - marzo', '10 - marzo', '17 - marzo',
            '24 - marzo', '31 - marzo', '7 - abril', '14 - abril',
        ];

        // Establecer una fecha inicial seleccionada
        $this->fechaSeleccionada = $this->fechas[0];
    }
    public function render()
    {
        return view('livewire.tutor-fecha-selector');
    }
}
