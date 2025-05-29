<?php

namespace App\Livewire;

use Livewire\Component;



class TutorTutoradosView extends Component
{
    //Ahi le adaptas, asi le puse nomas para calar
    public $nombre = "Jesus Kevin Aguirre Acosta";
    public $carrera = "Ingeniería en Sistemas Computacionales";
    public $porcActividades = 85;
    public $porcAsistencias = 85;
    public $necesidad = 'NO';
    public $search = ''; // <-- Propiedad pública para el input de búsqueda

    // Puedes añadir más filtros aquí si los necesitas
    public $filterByCareer = '';
    public $filterByStatus = '';


    // Método para resetear la paginación cuando cambia la búsqueda o los filtros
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
    public function render()
    {
        return view('livewire.tutor-tutorados-view');
    }
}
