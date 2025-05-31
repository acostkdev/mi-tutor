<?php

namespace App\Livewire;

use App\Models\Tutor;
use App\Models\Tutorado;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

class EditarPerfil extends Component
{

    public $user;

    public function mount($curp)  {

        try {
            $tipoUser = User::where('curp',  Crypt::decrypt($curp))->first('rol');

            switch($tipoUser->rol){
                case 'Profesor':
                    $this->user = Tutor::where('curp' , Crypt::decrypt($curp))->first();
                    break;

                case 'Estudiante':
                    $this->user = Tutorado::where('curp' , Crypt::decrypt($curp))->first();
                    break;

                default:
                    $this->user = null;
            }

        } catch (\Throwable $th) {
            redirect()->route('selector');
        }

    }
    public function render()
    {
        return view('livewire.editar-perfil');
    }
}
