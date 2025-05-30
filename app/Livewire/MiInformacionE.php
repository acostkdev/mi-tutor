<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tutorado;

class MiInformacionE extends Component
{
    public $hasDisability = null;
    public $disabilityDetails = '';

    public $hasIllness = null;
    public $illnessDetails = '';

    public $PsychologicalSituation = null;
    public $PsychologicalSituationDetails = '';

    public $generalNeeds = ''; // Para necesidadEspecial

    public $tutorado;
    public $curp = 'ROCS031223HMNMRLA6';

    public function mount()
    {
        $this->tutorado = Tutorado::where('curp', $this->curp)->first();

        if ($this->tutorado) {
            $this->hasDisability = $this->tutorado->discapacidadFisica ? 'Sí' : 'No';
            $this->disabilityDetails = $this->tutorado->discapacidadFisica;

            $this->hasIllness = $this->tutorado->enfemerdad ? 'Sí' : 'No';
            $this->illnessDetails = $this->tutorado->enfemerdad;

            $this->PsychologicalSituation = $this->tutorado->situacionPsicologica ? 'Sí' : 'No';
            $this->PsychologicalSituationDetails = $this->tutorado->situacionPsicologica;

            // Guardar el valor de la condición especial en el campo generalNeeds
            $this->generalNeeds = $this->tutorado->necesidadEspecial;
        }
    }

    public function updatedHasDisability()
    {
        if ($this->hasDisability !== 'Sí') {
            $this->disabilityDetails = '';
        }
    }

    public function updatedHasIllness()
    {
        if ($this->hasIllness !== 'Sí') {
            $this->illnessDetails = '';
        }
    }

    public function updatedHasSpecialCondition()
    {
        if ($this->hasSpecialCondition !== 'Sí') {
            $this->specialConditionDetails = '';
        }
    }

    public function saveSpecialNeeds()
    {
        if ($this->tutorado) {
            // Aquí actualizamos la columna 'necesidadEspecial' directamente con el valor de la condición especial
            $this->tutorado->discapacidadFisica = $this->hasDisability === 'Sí' ? $this->disabilityDetails : null;
            $this->tutorado->enfemerdad = $this->hasIllness === 'Sí' ? $this->illnessDetails : null;

            // Actualizamos 'necesidadEspecial' con la respuesta de la condición especial
            $this->tutorado->necesidadEspecial = $this->hasSpecialCondition === 'Sí' ? $this->specialConditionDetails : null;

            $this->tutorado->situacionPsicologica = $this->PsychologicalSituation === 'Sí' ? $this->PsychologicalSituationDetails : null;

            // Guardamos en la base de datos
            $this->tutorado->save();

            session()->flash('message', 'Información de necesidades especiales guardada correctamente.');
        }
    }

    public function render()
    {
        return view('livewire.mi-informacionE')
            ->layout('layouts.template-estudiante');
    }
}
