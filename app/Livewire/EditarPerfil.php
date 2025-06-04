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
    public $tipo;
    public $enfermedad = 'Si';
    public $discapcidad = 'Si';
    public $psicologica = 'Si';
    public $necesidadEsp = 'Si';


    public function mount($curp)  {

        try {
            $tipoUser = User::where('curp',  Crypt::decrypt($curp))->first('rol');

            switch($tipoUser->rol){
                case 'Profesor':
                    $this->user = Tutor::where('curp' , Crypt::decrypt($curp))->with('grupo')->first();
                    $this->tipo = 'Profesor';
                    //dd($this->user->grupo);
                    break;
                case 'Admin':
                    $this->user = Tutor::where('curp' , Crypt::decrypt($curp))->with('grupo')->first();
                    $this->tipo = 'Admin';
                    //dd($this->user->grupo);
                    break;
                case 'Estudiante':
                    $this->user = Tutorado::where('curp' , Crypt::decrypt($curp))->with('grupo')->first();
                    if($this->user->enfemerdad === null){
                        $this->enfermedad = 'No';
                    }
                    if($this->user->discapacidadFisica === null){
                        $this->discapcidad = 'No';
                    }
                    if($this->user->situacionPsicologica === null){
                        $this->psicologica = 'No';
                    }
                    if($this->user->necesidadEspecial === null){
                        $this->necesidadEsp = 'No';
                    }
                    $this->tipo = 'Estudiante';
                    break;

                default:
                    $this->user = null;
            }

            $this->data = $this->user->toArray();
            $this->grupos = Grupo::all();



        } catch (\Throwable $th) {
            redirect()->route('admin-editar-perfil');
        }

    }


    public function guardar(){
        //dd($this->data);
        $this->validarDatos();
        $this->user->update($this->data);
        session()->flash('succesStore','Datos actualizados');
        //dd('guardado');
    }

    public function validarDatos(){
        //dd($this->tipo);
        if($this->tipo === 'Estudiante'){
            $this->validate([
                        'data.curp' => 'required|max:18',
                        'data.nombres' => 'required|min:1',
                        'data.fechaNacimiento' => 'required',
                        'data.apellidoPaterno' => 'required|min:1',
                        'data.apellidoMaterno' => 'required|min:1',
                        'data.estadoCivil' => 'required|in:Soltero/a,Casado/a,Viudo/a',
                        'data.telefono' => 'required|min:1',
                        'data.email' => 'required',
                        'data.codigoPostal' => 'required|min:1',
                        'data.estado' => 'required|min:1',
                        'data.municipio' => 'required|min:1',
                        'data.calleYnumero' => 'required|min:1',
                        'data.carrera' => 'required|min:1',
                        'data.genero' => 'required|in:M,F',
                        'data.idGrupo' => 'required|min:1',

                    ],[
                    // Mensajes para reglas 'required'
                    'data.curp.required' => 'El campo CURP es requerido',
                    'data.nombres.required' => 'El campo Nombres es requerido',
                    'data.fechaNacimiento.required' => 'El campo Fecha de nacimiento es requerido',
                    'data.apellidoPaterno.required' => 'El campo Apellido paterno es requerido',
                    'data.apellidoMaterno.required' => 'El campo Apellido materno es requerido',
                    'data.estadoCivil.required' => 'El campo Estado civil es requerido',
                    'data.telefono.required' => 'El campo Teléfono es requerido',
                    'data.email.required' => 'El campo Correo electrónico es requerido',
                    'data.codigoPostal.required' => 'El campo Código postal es requerido',
                    'data.estado.required' => 'El campo Estado es requerido',
                    'data.municipio.required' => 'El campo Municipio es requerido',
                    'data.calleYnumero.required' => 'El campo Calle y número es requerido',
                    'data.carrera.required' => 'El campo Carrera es requerido',
                    'data.genero.required' => 'El campo Género es requerido',
                    'data.idGrupo.required' => 'El campo Grupo es requerido',
                    'data.contrasena.required' => 'El campo Contraseña es requerido',

                    // Mensajes para reglas 'max' y 'min'
                    'data.curp.max' => 'La CURP no debe exceder los 18 caracteres',
                    'data.contrasena.min' => 'La contraseña debe tener al menos 8 caracteres',

                    // Mensajes para reglas 'in'
                    'data.estadoCivil.in' => 'El estado civil debe ser: Soltero/a, Casado/a o Viudo/a',
                    'data.genero.in' => 'El género debe ser M (Masculino) o F (Femenino)',

                    // Mensaje genérico para campos que solo requieren 'min:1'
                    'data.*.min' => 'Este campo es obligatorio',

                    // Mensaje para email (puedes agregar más específico si lo deseas)
                    'data.email.email' => 'Debe ingresar un correo electrónico válido'
                    ]);

        } else if($this->tipo === 'Profesor' || $this->tipo === 'Admin'){
            $this->validate([
                        'data.curp' => 'required|max:18',
                        'data.nombres' => 'required|min:1',
                        'data.fechaNacimiento' => 'required',
                        'data.apellidoPaterno' => 'required|min:1',
                        'data.apellidoMaterno' => 'required|min:1',
                        'data.estadoCivil' => 'required|in:Soltero/a,Casado/a,Viudo/a',
                        'data.telefono' => 'required|min:1',
                        'data.email' => 'required',
                        'data.codigoPostal' => 'required|min:1',
                        'data.estado' => 'required|min:1',
                        'data.municipio' => 'required|min:1',
                        'data.calleYnumero' => 'required|min:1',
                        'data.genero' => 'required|in:M,F',
                        'data.RFC' => 'required|max:13',
                        'data.cedulaProfesional' => 'required|min:1',
                        'data.titulo' => 'required|min:1',
                        'data.especialidad' => 'required|min:1',
                    ],[
                    // Mensajes para reglas 'required'
                    'data.curp.required' => 'El campo CURP es requerido',
                    'data.nombres.required' => 'El campo Nombres es requerido',
                    'data.fechaNacimiento.required' => 'El campo Fecha de nacimiento es requerido',
                    'data.apellidoPaterno.required' => 'El campo Apellido paterno es requerido',
                    'data.apellidoMaterno.required' => 'El campo Apellido materno es requerido',
                    'data.estadoCivil.required' => 'El campo Estado civil es requerido',
                    'data.telefono.required' => 'El campo Teléfono es requerido',
                    'data.email.required' => 'El campo Correo electrónico es requerido',
                    'data.codigoPostal.required' => 'El campo Código postal es requerido',
                    'data.estado.required' => 'El campo Estado es requerido',
                    'data.municipio.required' => 'El campo Municipio es requerido',
                    'data.calleYnumero.required' => 'El campo Calle y número es requerido',
                    'data.genero.required' => 'El campo Género es requerido',
                    'data.contrasena.required' => 'El campo Contraseña es requerido',
                    'data.RFC.required' => 'El campo RFC es requerido',
                    'data.cedulaProfesional.required' => 'El campo Cedula es requerido',
                    'data.titulo.required' => 'El campo Titulo es requerido',
                    'data.especialidad.required' => 'El campo Especialidad es requerido',

                    // Mensajes para reglas 'max' y 'min'
                    'data.curp.max' => 'La CURP no debe exceder los 18 caracteres',
                    'data.RFC.max' => 'La RFC no debe exceder los 13 caracteres',
                    'data.contrasena.min' => 'La contraseña debe tener al menos 8 caracteres',

                    // Mensajes para reglas 'in'
                    'data.estadoCivil.in' => 'El estado civil debe ser: Soltero/a, Casado/a o Viudo/a',
                    'data.genero.in' => 'El género debe ser M (Masculino) o F (Femenino)',

                    // Mensaje genérico para campos que solo requieren 'min:1'
                    'data.*.min' => 'Este campo es obligatorio',

                    // Mensaje para email (puedes agregar más específico si lo deseas)
                    'data.email.email' => 'Debe ingresar un correo electrónico válido'
            ]);
        }
    }

    public function render()
    {
        if($this->enfermedad === 'No'){
            $this->data['enfemerdad'] = null;
        }
        if($this->discapcidad === 'No'){
            $this->data['discapacidadFisica'] = null;
        }
        if($this->psicologica === 'No'){
            $this->data['situacionPsicologica'] = null;
        }
        if($this->necesidadEsp === 'No'){
            $this->data['necesidadEspecial'] = null;
        }

        return view('livewire.editar-perfil');
    }
}
