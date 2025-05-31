<?php

namespace App\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\Tutorado;
use App\Models\Cita;

class TutorTutoradoNecesidadView extends Component
{
    public $alumno;
    public $showModal = false; // Property to control modal visibility
    public $citas = [];
    public $idCuentaTutorado;



    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }
    
    public function mount($idCuentaTutorado)
{
    $this->idCuentaTutorado = $idCuentaTutorado;

    $tutorado = Tutorado::where('idCuentaTutorado', $idCuentaTutorado)->firstOrFail();

    $fotoPath = public_path('images/tutor/' . $tutorado->fotoPerfil);
    $fotoFinal = file_exists($fotoPath) ? $tutorado->fotoPerfil : 'default.webp';

    $this->alumno = (object) [
        'id' => $tutorado->idCuentaTutorado,
        'nombre' => $tutorado->nombres,
        'apellido_paterno' => $tutorado->apellidoPaterno,
        'apellido_materno' => $tutorado->apellidoMaterno,
        'fecha_nacimiento' => Carbon::parse($tutorado->fechaNacimiento),
        'genero' => $tutorado->genero,
        'curp' => $tutorado->curp,
        'matricula' => $tutorado->matricula,
        'tutor_asignado' => 'Aurelio Amaury Coria Ramirez',
        'foto_perfil' => asset('images/tutor/' . $fotoFinal),
        'discapacidad' => $tutorado->discapacidadFisica ?? 'NO',
        'enfermedad' => $tutorado->enfemerdad ?? 'NO',
        'condicion_especial' => $tutorado->necesidadEspecial ?? 'NO',
    ];

    $this->citas = Cita::where('idCuentaTutorado', $idCuentaTutorado)->latest()->get();
}
    public function render()
    {
        return view('livewire.tutor-tutorado-necesidad-view');
    }
}
