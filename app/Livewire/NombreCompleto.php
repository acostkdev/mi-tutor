<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\Tutorado;

class NombreCompleto extends Component
{
    public $nombre_completo;

    public function mount() 
    {
        $tutorado = Tutorado::first();

        if ($tutorado) {
            $this->nombre_completo = $tutorado->nombres . ' ' . $tutorado->apellidoPaterno . ' ' . $tutorado->apellidoMaterno;
        } else {
            $this->nombre_completo = 'Usuario desconocido';
        }
    }


    public function render()
    {
        return view('livewire.nombre-completo');
    }
}
