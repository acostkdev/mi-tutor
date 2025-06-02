<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Grupo;
use App\Models\CicloEscolar;
use App\Models\Actividad;
use App\Models\Tutor;

class TutorActividadesConsultaCard extends Component
{
    public $grupo;
    public $ciclo;
    public $grupos = [];
    public $ciclos = [];
    public $actividades = [];

    public function mount()
    {
        $curp = session('curp');
        $tutorId = Tutor::where('curp', $curp)->value('idCuentaTutor');

        $this->grupos = Grupo::where('idCuentaTutor', $tutorId)->get();
        $this->ciclos = CicloEscolar::where('idCuentaTutor', $tutorId)->get();
    }

    public function consultarActividades()
    {
        $this->actividades = Actividad::where('idGrupo', $this->grupo)
            ->where('idCicloEscolar', $this->ciclo)
            ->orderBy('fecha', 'asc')
            ->get();
    }

    public function guardar()
{
    return redirect()->route('tutor.actividades', [
        'grupoId' => $this->grupo,
        'cicloId' => $this->ciclo,
    ]);
}


    public function render()
    {
        return view('livewire.tutor-actividades-consulta-card');
    }
}

