<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\ExamenVocacional;
use App\Models\Tutorado;

class Examenv extends Component
{
    public $examen;
    public $tutorado;

    public function mount()
    {
        $curp = session('curp');

        if ($curp) {
            $this->tutorado = Tutorado::where('curp', $curp)->first();

            if (!$this->tutorado) {
                abort(403, 'Usuario no encontrado');
            }

            // Solo cargar examen existente, NO crear aquí
            //$this->examen = ExamenVocacional::where('idCuentaTutorado', $this->tutorado->id)->first();
        } else {
            abort(403, 'No has iniciado sesión');
        }
    }

    // Método para crear o actualizar el examen cuando el usuario termine
    public function guardar($datosExamen)
    {
        // Validar datos recibidos (puedes adaptar esta validación)
        $this->validate([
            'areasDeEspecialidad' => 'required',
            // otros campos y reglas que necesites
        ]);

        if ($this->examen) {
            // Actualizar examen existente
            $this->examen->update($datosExamen);
        } else {
            // Crear nuevo examen cuando se termine
            $this->examen = ExamenVocacional::create(array_merge([
                'idCuentaTutorado' => $this->tutorado->id,
            ], $datosExamen));
        }

        // Opcional: emitir evento o mensaje de éxito
        $this->emit('examenGuardado');
    }

    public function render()
    {
        return view('livewire.examenv');
    }
}
