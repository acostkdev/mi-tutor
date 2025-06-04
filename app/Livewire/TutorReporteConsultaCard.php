<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Grupo;
use App\Models\CicloEscolar;

class TutorReporteConsultaCard extends Component
{
    public $grupo;
    public $ciclo;
    public $grupos = [];
    public $ciclos = [];

    public function mount()
{
    $curp = session('curp');
    $tutorId = \App\Models\Tutor::where('curp', $curp)->value('idCuentaTutor');

    $this->grupos = Grupo::where('idCuentaTutor', $tutorId)->get();
    $this->ciclos = CicloEscolar::where('idCuentaTutor', $tutorId)->get();
}

public function guardar()
{
    return redirect()->route('tutor.reportes.result', [
        'grupoId' => $this->grupo,
        'cicloId' => $this->ciclo,
    ]);
}

    public function render()
    {
        return view('livewire.tutor-reporte-consulta-card');
    }
}
