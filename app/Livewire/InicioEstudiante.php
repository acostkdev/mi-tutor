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
    $tutorado = \App\Models\Tutorado::first(); // 👈 así jalas el primero de la tabla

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
