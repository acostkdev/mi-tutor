<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginForm extends Component
{
    public $curp;
    public $contrasena;
    protected $rules = [
        'curp' => 'required|exists:users,curp', // La validación para 'curp'
        'contrasena' => 'required',
    ];

    public function login()
    {
        $this->validate();


        if (Auth::attempt(['curp' => $this->curp, 'password' => $this->contrasena])) {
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
