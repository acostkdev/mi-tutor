<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginForm extends Component
{
    public $curp;
    public $contrasena;
    public $loginExitoso = false;

    protected $rules = [
        'curp' => 'required|exists:users,curp',
        'contrasena' => 'required|min:8',
    ];

    public function login()
{
    // Validación básica para evitar enviar campos vacíos
    $this->validate([
        'curp' => 'required',
        'contrasena' => 'required|min:8',
    ]);

    $user = User::where('curp', $this->curp)->first();

    // Si no se encuentra un usuario con esa CURP
    if (!$user) {
        throw ValidationException::withMessages([
            'curp' => ['La CURP ingresada no está registrada.'],
        ]);
    }

    // Si la CURP existe pero la contraseña no coincide
    if (!Hash::check($this->contrasena, $user->contrasena)) {
        throw ValidationException::withMessages([
            'contrasena' => ['La contraseña es incorrecta.'],
        ]);
    }

    // Login exitoso (aquí podrías guardar info extra si gustas)
    $this->loginExitoso = true;

    return redirect()->route('dashboard.prueba');
}

    public function render()
    {
        return view('livewire.login-form');
    }
}
