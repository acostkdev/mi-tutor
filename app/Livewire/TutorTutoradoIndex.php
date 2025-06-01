<?php

namespace App\Livewire;

use Livewire\Component;
use Carbon\Carbon;
use App\Models\Tutorado;
use App\Models\Tutor;

class TutorTutoradoIndex extends Component
{
    public $alumno;
    public $idCuentaTutorado;

    public function mount($idCuentaTutorado)
{
    $this->idCuentaTutorado = $idCuentaTutorado;

    // Carga también el grupo y el tutor del grupo
    $tutorado = Tutorado::with('grupo.tutor')->where('idCuentaTutorado', $this->idCuentaTutorado)->firstOrFail();

    $fotoPath = public_path('images/tutor/' . $tutorado->fotoPerfil);
    $fotoPerfil = file_exists($fotoPath) ? $tutorado->fotoPerfil : 'default.webp';

    $nombreTutor = optional($tutorado->grupo->tutor)->nombres
        ? $tutorado->grupo->tutor->nombres . ' ' .
        $tutorado->grupo->tutor->apellidoPaterno . ' ' .
        $tutorado->grupo->tutor->apellidoMaterno
        : 'Sin tutor asignado';

    $this->alumno = (object) [
        'id' => $tutorado->idCuentaTutorado,
        'nombre' => $tutorado->nombres,
        'apellido_paterno' => $tutorado->apellidoPaterno,
        'apellido_materno' => $tutorado->apellidoMaterno,
        'fecha_nacimiento' => \Carbon\Carbon::parse($tutorado->fechaNacimiento),
        'genero' => $tutorado->genero,
        'curp' => $tutorado->curp,
        'tutor_asignado' => $nombreTutor,
        'foto_perfil' => asset('images/tutor/' . $fotoPerfil),
        'discapacidad' => $tutorado->discapacidadFisica ?? 'NO',
        'enfermedad' => $tutorado->enfemerdad ?? 'NO',
        'condicion_especial' => $tutorado->necesidadEspecial ? 'SI' : 'NO',
            'actividades' => collect([
                (object)['numero' => '01', 'nombre' => 'Comprensión Lectora', 'estado' => 'Completada'],
                (object)['numero' => '02', 'nombre' => 'FODA', 'estado' => 'En curso'],
                (object)['numero' => '03', 'nombre' => 'Encuesta', 'estado' => 'Sin comenzar'],
                (object)['numero' => '04', 'nombre' => 'Examen de Diagnóstico', 'estado' => 'Completada'],
                (object)['numero' => '05', 'nombre' => 'Taller de Habilidades', 'estado' => 'En curso'],
                (object)['numero' => '06', 'nombre' => 'Reunión Individual', 'estado' => 'Sin comenzar'],
                (object)['numero' => '07', 'nombre' => 'Proyecto Integrador', 'estado' => 'Completada'],
            ]),
        ];
    }

    public function render()
    {
        return view('livewire.tutor-tutorado-index');
    }
}
