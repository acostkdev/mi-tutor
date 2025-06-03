<?php

namespace App\Livewire;

use App\Models\ExamenVocacional;
use App\Models\Foda;
use App\Models\Tutorado;
use App\Models\Lectura;
use App\Models\Vida;
use Livewire\Component;

class TutorActividadesMostrarView extends Component
{
    public $grupoId;
    public $nAct;
    public $tutoradosGrupo;
    public $tutoradosActividad;
    public function render()
    {
        return view('livewire.tutor-actividades-mostrar-view');
    }
    public function mount($grupoId, $nAct)
    {
        $this->grupoId = $grupoId;
        $this->nAct = $nAct;
        $this->tutoradosGrupo = Tutorado::where('idGrupo', $grupoId)->get();
        switch ($nAct) {
            case '01': //Comprension
                foreach ($this->tutoradosGrupo as $tutorado) {
                    if (Lectura::where('idCuentaTutorado', $tutorado->idCuentaTutorado)->exists()) {
                        $this->tutoradosActividad[] = $tutorado;
                    }
                }
                break; //Foda
            case '02':
                foreach ($this->tutoradosGrupo as $tutorado) {
                    if (Foda::where('idCuentaTutorado', $tutorado->idCuentaTutorado)->exists()) {
                        $this->tutoradosActividad[] = $tutorado;
                    }
                }
                break;
            // Agrega más casos según sea necesario
            case '03': //Vida
                foreach ($this->tutoradosGrupo as $tutorado) {
                    if (Vida::where('idCuentaTutorado', $tutorado->idCuentaTutorado)->exists()) {
                        $this->tutoradosActividad[] = $tutorado;
                    }
                }
                break;
            case '04': //Vocaci
                foreach ($this->tutoradosGrupo as $tutorado) {
                    if (ExamenVocacional::where('idCuentaTutorado', $tutorado->idCuentaTutorado)->exists()) {
                        $this->tutoradosActividad[] = $tutorado;
                    }
                }
                break;
        }
    }
}
