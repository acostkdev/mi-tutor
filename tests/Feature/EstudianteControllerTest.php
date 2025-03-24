<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class EstudianteControllerTest extends TestCase
{
    /** @test */
    #[Test]
    public function puede_ver_la_pagina_de_inicio()
    {
        // Crear un usuario de prueba
        /** @var \App\Models\User $usuario */
        $usuario = User::factory()->create();  // Usamos la fábrica para crear un usuario

        // Autenticamos al usuario
        $response = $this->actingAs($usuario)  // Aquí autenticamos al usuario
                        ->get('/inicio');  // Realizamos la petición GET a la ruta '/inicio'

        $response->assertStatus(200);

        $response->assertViewIs('estudiante.inicio');
    }

}