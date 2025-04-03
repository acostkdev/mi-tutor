<?php

namespace App\Livewire;

use Livewire\Component;

class MiInformacionE extends Component
{
    // Variables for the form fields - these would normally be populated from the database
    // but we're just setting default values for the design
    public $hasDisability = null;
    public $disabilityDetails = '';
    public $hasIllness = null;
    public $illnessDetails = '';
    public $hasSpecialCondition = null;
    public $specialConditionDetails = '';
    public function render()
    {
        return view('livewire.mi-informacionE');
    }


    // Method to toggle visibility of detail fields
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

    // Method to save the form - this would normally save to the database
    public function saveSpecialNeeds()
    {
        // Just for the design, this method doesn't do anything
    }
}


