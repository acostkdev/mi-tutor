<?php

namespace App\Livewire;

use App\Models\Tutor;
use App\Models\Tutorado;
use App\Models\User;
use Livewire\Component;

class EditarPerfil extends Component
{

    public $user;

    public function mount($curp)  {
        $tipoUser = User::where('curp', $curp)->first('rol');

        switch($tipoUser->rol){
            case 'Profesor':
                $this->user = Tutor::where('curp' , $curp)->first();
                break;

            case 'Estudiante':
                $this->user = Tutorado::where('curp' , $curp)->first();
                break;

            default:
                $this->user = null;
        }



    }
    public function render()
    {
        return view('livewire.editar-perfil');
    }
}
