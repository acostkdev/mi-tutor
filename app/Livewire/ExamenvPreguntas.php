<?php

namespace App\Livewire;

use Livewire\Component;

class ExamenvPreguntas extends Component
{
    public $currentStep = 1;

    public function nextStep()
    {
        if ($this->currentStep < 4) {
            $this->currentStep++;
        }
    }

    public function finishExam()
    {
        return redirect()->route('tutor.actividades.banco.actividad.examenv.resultados');
    }

    public function prevStep()
    {
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function render()
    {
        return view('livewire.examenv-preguntas');
    }
}
