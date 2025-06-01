<?php

namespace App\Livewire;

use App\Models\Grupo;
use App\Models\Tutor;
use App\Models\Tutorado;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Livewire\Component;

use function PHPUnit\Framework\isArray;
use function PHPUnit\Framework\isNull;

class EditarPerfil extends Component
{

    public $user;
    public $data;
    public $grupos;
    public $enfermedad;
    public $discapcidad = 'Si';
    public $psicologica = 'Si';
    protected $listeners = ['enfermedadCambiada' => 'actualizarEnfermedad'];

    public function mount($curp)  {

        try {
            $tipoUser = User::where('curp',  Crypt::decrypt($curp))->first('rol');

            switch($tipoUser->rol){
                case 'Profesor':
                    $this->user = Tutor::where('curp' , Crypt::decrypt($curp))->with('grupo')->first();
                    //dd($this->user->grupo);
                    break;

                case 'Estudiante':
                    $this->user = Tutorado::where('curp' , Crypt::decrypt($curp))->with('grupo')->first();
                    if(isNull($this->user->enfemerdad)){
                        $this->enfermedad = 'No';
                    }
                    break;

                default:
                    $this->user = null;
            }

            $this->data = $this->user->toArray();
            $this->grupos = Grupo::all();



        } catch (\Throwable $th) {
            redirect()->route('selector');
        }

    }

    public function actualizarEnfermedad($valor)
    {
        dd('cambio' , $valor);
    }


    public function guardar(){
        dd($this->data);

        //$this->user->update($this->data);
        dd('guardado');
    }
    public function render()
    {
        return view('livewire.editar-perfil');
    }
}
