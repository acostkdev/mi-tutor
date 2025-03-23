<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginForm extends Component
{
    public $curp;
    public $contrasena;
    public $rol;
    protected $rules = [
        'curp' => 'required|exists:users,curp', // La validación para 'curp'
        'contrasena' => 'required',
        'rol' => 'required'
    ];

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['curp' => $this->curp, 'contrasena' => $this->contrasena, 'rol' => $this->rol])) {
            session()->flash('message', 'Login successful');
            return redirect()->route('dashboard');  // Redirige después del login exitoso
        } else {
            throw ValidationException::withMessages([
                'curp' => ['The provided credentials are incorrect.'],
            ]);
        }
    }

    public function render()
    {
        return view('livewire.login-form');
    }
}
