<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class PerfilUsuario extends Component
{
    public $name;
    public $email;
    public $avatarUrl;

    public function mount()
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
        // Si tu usuario tiene un campo avatar en la BD:
        $this->avatarUrl = $user->avatar_url
            ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name);
    }

    public function render()
    {
        return view('livewire.perfil-usuario');
    }
}
