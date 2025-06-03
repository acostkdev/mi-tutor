<?php

namespace App\Livewire;

use App\Models\Asistencia;
use App\Models\ExamenVocacional;
use App\Models\Foda;
use App\Models\Lectura;
use App\Models\Tutorado;
use App\Models\Vida;
use Livewire\Component;
use Carbon\Carbon;

class TutorTutoradosView extends Component
{
    public $search = '';
    public $filterByCareer = '';
    public $filterByStatus = '';
    public $grupo;
    public $fecha;


    public function mount($grupo = null)
    {
        $this->grupo = $grupo;
        $this->fecha = now()->startOfWeek()->toDateString();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterByCareer()
    {
        $this->resetPage();
    }

    public function updatingFilterByStatus()
    {
        $this->resetPage();
    }

/*public function asistenciasSemana($fecha)
{
    $inicio = Carbon::parse($fecha)->startOfWeek();
    $fin = $inicio->copy()->endOfWeek();

    return Asistencia::where('idCuentaTutorado', $this->idCuentaTutorado)
        ->whereBetween('asistencia', [$inicio, $fin])
        ->count();
}*/

public function render()
{
    $tutor = \App\Models\Tutor::where('curp', session('curp'))->first();
    $grupos = $tutor
        ? \App\Models\Grupo::where('idCuentaTutor', $tutor->idCuentaTutor)->get()
        : collect();

    $fechaInicio = Carbon::parse($this->fecha)->startOfWeek();
    $fechaFin = $fechaInicio->copy()->endOfWeek();

    $tutorados = Tutorado::with('grupo')
    ->where('idGrupo', $this->grupo)
    ->where(function ($query) {
        $query->where('nombres', 'like', "%{$this->search}%")
            ->orWhere('apellidoPaterno', 'like', "%{$this->search}%")
            ->orWhere('apellidoMaterno', 'like', "%{$this->search}%");
    })
    ->get()
    ->map(function ($tutorado) use ($fechaInicio, $fechaFin) {
        $nombreCompleto = $tutorado->nombres . ' ' . $tutorado->apellidoPaterno . ' ' . $tutorado->apellidoMaterno;
        $carrera = $tutorado->carrera;
        $necesidad = $tutorado->necesidadEspecial ? 'SI' : 'NO';

        $asistenciasSemana = \App\Models\Asistencia::where('idCuentaTutorado', $tutorado->idCuentaTutorado)
            ->whereBetween('asistencia', [$fechaInicio, $fechaFin])
            ->count();
        $asistenciasTotales = \App\Models\Asistencia::where('idCuentaTutorado', $tutorado->idCuentaTutorado)->count();
        $porcentajeAsistencia = round(($asistenciasTotales / 24) * 100, 2);

        $actividadesTotales=4;
        $porcentajeActividades = 0;
        $actividadesHechas = 0;
        if(Foda::where('idCuentaTutorado',$tutorado->idCuentaTutorado)->exists()){
            $porcentajeActividades += 25;
            $actividadesHechas++;
        }
        if(ExamenVocacional::where('idCuentaTutorado',$tutorado->idCuentaTutorado)->exists()){
            $porcentajeActividades += 25;
            $actividadesHechas++;
        }
        if(Vida::where('idCuentaTutorado',$tutorado->idCuentaTutorado)->exists()){
            $porcentajeActividades += 25;
            $actividadesHechas++;
        }
        if(Lectura::where('idCuentaTutorado',$tutorado->idCuentaTutorado)->exists()){
            $porcentajeActividades += 25;
            $actividadesHechas++;
        }

        return (object) [
        'idCuentaTutorado' => $tutorado->idCuentaTutorado, // <--- añade esta línea
        'nombres' => $tutorado->nombres,
        'apellidoPaterno' => $tutorado->apellidoPaterno,
        'apellidoMaterno' => $tutorado->apellidoMaterno,
        'carrera' => $carrera,
        'necesidadEspecial' => $tutorado->necesidadEspecial,
        'asistenciasSemana' => $asistenciasSemana,
        'asistenciasTotales' => $asistenciasTotales,
        'porcentajeAsistencia' => $porcentajeAsistencia,
        'porcentajeActividades' => $porcentajeActividades,
        'actividadesHechas' => $actividadesHechas,
    ];
    });


    return view('livewire.tutor-tutorados-view', [
        'tutorados' => $tutorados,
        'grupos' => $grupos,
    ]);
}

}



