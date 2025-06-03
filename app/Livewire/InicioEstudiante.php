<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Tutorado;

class InicioEstudiante extends Component
{
    public $nombre;
    public $matricula;
    public $carrera;
    public $necesidad_especial;
    public $tutorado;


  public function mount()
{

     $curp = session('curp');

    if ($curp) {
        $this->tutorado = Tutorado::where('curp', $curp)->first();
    } else {
        $this->tutorado = null;
    }

    
$tutorado = Tutorado::where('curp', session('curp'))->first();
    if ($tutorado) {
        $this->nombre = $tutorado->nombres;
        // ...
    }
    if ($tutorado) {
        $this->tutorado = $tutorado;
        $this->nombre = $tutorado->nombres;
        $this->matricula = $tutorado->idCuentaTutorado;
        $this->carrera = $tutorado->carrera;
        $this->necesidad_especial = $tutorado->necesidad_especial ? 'SI' : 'NO';
    }
}


    public function render()
    {
        return view('livewire.inicio-estudiante');
    }
}
