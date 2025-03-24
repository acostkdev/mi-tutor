<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EstudianteController extends Controller
{
    public function inicio()
    {
        // Obtener el usuario autenticado
        $estudiante = Auth::user(); // Obtienes el usuario actual de Jetstream
        
        // Asegúrate de pasar el usuario a la vista
        return view('estudiante.inicio', compact('estudiante'));
    }
}
