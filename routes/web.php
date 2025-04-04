<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\LoginForm;

Route::get('/', function () {
    return view('welcome');
});

//Ruta para el ejemplo de la tarjeta KEVIN
Route::get('/aviso-examen', function () {
    return view('aviso-examen-example');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/modal', function () {
    return view('components.modal');
});

Route::get('/login-custom', LoginForm::class)->name('login.custom');

Route::get('/dashboard-prueba', function () {
    return view('dashboard-prueba');
})->name('dashboard.prueba');
