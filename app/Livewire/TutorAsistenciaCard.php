<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tutorado;
use App\Models\Asistencia;

class TutorAsistenciaCard extends Component
{
    public $grupoId;
    public $tutorados = [];
    public $asistencias = [];

    public function mount($grupoId)
{
    $this->grupoId = $grupoId;
    $this->tutorados = Tutorado::where('idGrupo', $grupoId)->get();

    foreach ($this->tutorados as $tutorado) {
        $registro = Asistencia::where('idCuentaTutorado', $tutorado->idCuentaTutorado)->first();
        $this->asistencias[$tutorado->idCuentaTutorado] = $registro ? (bool) $registro->asistencia : false;
    }
}

public function cambiarEstadoAsistencia($id)
{
    dd('click recibido', $id);
    // Buscar si ya existe una asistencia
    $asistencia = Asistencia::firstOrNew(['idCuentaTutorado' => $id]);

    // Alternar el estado de asistencia
    $asistencia->asistencia = !$asistencia->asistencia;

    // Guardar en base de datos
    $asistencia->save();

    // Actualizar el estado en el arreglo local
    $this->asistencias[$id] = $asistencia->asistencia;
}


    public function render()
    {
        return view('livewire.tutor-asistencia-card', [
            'tutorados' => $this->tutorados,
            'asistencias' => $this->asistencias
        ]);
    }
}

