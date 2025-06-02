<?php

namespace App\Livewire;

use App\Models\CicloEscolar;
use App\Models\Grupo;
use App\Models\Tutor;
use Livewire\Component;



class TutorActividadesConsultaCard extends Component
{
    public $grupo;
    public $c;
    public $grupos;
    public $ciclos;

    public function guardar()
    {
        if ($this->grupo && $this->c) {
            dd($this->grupo);
            return redirect()->route('tutor.actividades.banco.index', ['grupoId' => $this->grupo]);
        }
    }

    public function mount()
    {
        $curp = session('curp');
        $tutor = Tutor::where('curp', $curp)->first();
        $this->grupos = $tutor ? Grupo::where('idCuentaTutor', $tutor->idCuentaTutor)->get() : collect();
        $this->ciclos = $tutor ? CicloEscolar::where('idCuentaTutor', $tutor->idCuentaTutor)->get() : collect();
    }

    public function render()
    {
        return view('livewire.tutor-actividades-consulta-card');
    }
}

