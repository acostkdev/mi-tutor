<?php

namespace App\Livewire;

use Livewire\Component;

class TutorNavbar extends Component
{
    // Puedes pasar propiedades si el nombre del usuario o la imagen de perfil cambian.
    public $userName = 'Ramon Ramirez Ambriz';
    public $userAvatar = 'https://images.ctfassets.net/h6goo9gw1hh6/2sNZtFAWOdP1lmQ33VwRN3/e40b6ea6361a1abe28f32e7910f63b66/1-intro-photo-final.jpg?w=1200&h=992&fl=progressive&q=70&fm=jpg'; // URL de imagen de perfil de ejemplo
    public $isDropdownOpen = false; // Nueva propiedad para controlar el estado del dropdown

    public function render()
    {
        return view('livewire.tutor-navbar');
    }

    public function toggleDropdown()
    {
        $this->isDropdownOpen = !$this->isDropdownOpen;
    }

    // Si tuvieras alguna lógica de logout u otras acciones en el navbar, irían aquí.
    public function logout()
    {
        //auth()->logout();
        return redirect()->to('/login'); // Redirige a la página de login después de cerrar sesión
    }
}
