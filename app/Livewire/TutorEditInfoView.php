<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class TutorEditInfoView extends Component
{
    use WithFileUploads;

    public $foto, $nuevaFoto;
    public $nombres, $apellidoPaterno, $apellidoMaterno, $fechaNacimiento;
    public $genero, $telefono, $estadoCivil, $email, $municipio;
    public $estado, $calleYnumero, $codigoPostal, $colonia;

    protected $rules = [
        'nombres' => 'required|string|max:30',
        'apellidoPaterno' => 'required|string|max:20',
        'apellidoMaterno' => 'required|string|max:20',
        'fechaNacimiento' => 'required|date',
        'genero' => 'required|string|max:12',
        'telefono' => 'required|string|max:11',
        'estadoCivil' => 'required|string|max:10',
        'email' => 'required|email|max:50',
        'municipio' => 'required|string|max:30',
        'estado' => 'required|string|max:30',
        'calleYnumero' => 'required|string|max:70',
        'codigoPostal' => 'required|string|max:5',
        'colonia' => 'nullable|string|max:50',
    ];

    public function mount()
    {
        $curpEstatica = "CURP1234567890123";
        $this->nombres = 'Juan';
        $this->apellidoPaterno = 'Aguirre';
        $this->apellidoMaterno = 'Acuña';
        $this->fechaNacimiento = '2000-01-01';
        $this->genero = 'Masculino'; // o 'Femenino', según el caso
        $this->telefono = '1234567890'; // o el número de teléfono del tutorado
        $this->estadoCivil = 'Soltero'; // o 'Casado', según el caso
        $this->email = 'juan.aguirre@example.com';
        $this->municipio = 'Ciudad de México'; // o el municipio del tutorado
        $this->estado = 'Ciudad de México'; // o el estado del tutorado
        $this->calleYnumero = 'Calle Falsa 123'; // o la dirección del tutorado
        $this->codigoPostal = '01234'; // o el código postal del tutorado
        $this->colonia = 'Colonia Ejemplo'; // o la colonia del tutorado
        $this->foto = 'https://images.ctfassets.net/h6goo9gw1hh6/2sNZtFAWOdP1lmQ33VwRN3/e40b6ea6361a1abe28f32e7910f63b66/1-intro-photo-final.jpg?w=1200&h=992&fl=progressive&q=70&fm=jpg'; // URL de imagen de perfil de ejemplo

    }

    public function actualizarInformacion()
    {
        /*
        $this->validate();

        $curpEstatica = "CURP1234567890123";

        $tutorado = Tutorado::where('curp', $curpEstatica)->firstOrFail();

        $tutorado->update([
            'nombres' => $this->nombres,
            'apellidoPaterno' => $this->apellidoPaterno,
            'apellidoMaterno' => $this->apellidoMaterno,
            'fechaNacimiento' => $this->fechaNacimiento,
            'genero' => $this->genero,
            'telefono' => $this->telefono,
            'estadoCivil' => $this->estadoCivil,
            'email' => $this->email,
            'municipio' => $this->municipio,
            'estado' => $this->estado,
            'calleYnumero' => $this->calleYnumero,
            'codigoPostal' => $this->codigoPostal,
            'colonia' => $this->colonia

        ]);
        if ($this->nuevaFoto) {
            $nombreArchivo = $this->nuevaFoto->store('fotos', 'public');
            $tutorado->foto = $nombreArchivo;
        }


        session()->flash('mensaje', '¡Datos actualizados correctamente!');
        */
    }

    public function render()
    {
        return view('livewire.tutor-edit-info-view');
    }
}
