<?php

namespace App\Livewire;

use Livewire\Component;

class TutorActividadesView extends Component
{
    //Ahi le adaptas, asi le puse nomas para calar
    public $nombre = "Analisis FODA";
    public $numero = 1;
    public $tipo = "Autoconocimiento";
    public $terminado = 'EN PROCESO';//-> 'SIN COMENZAR' | 'COMCLUIDA' | 'PENDIENTE
    public $search = ''; // <-- Propiedad pública para el input de búsqueda

    // CAMBIA A LOS FILTROS CORRECTOS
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
        return view('livewire.tutor-actividades-view');
    }
}
