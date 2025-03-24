<?php

namespace Tests\Feature;

use Livewire\Livewire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class Presentacion extends TestCase
{
    use RefreshDatabase;
    
    /**
     * ALEXXXIS
     * Test para ver si se puede crear un usuario
     */
    public function test_crear_usuario(): void
    {
        $data = [
            'curp' => 'GACA030930HGTRNLA9',
            'contrasena' => '12345678',
            'rol' => 'A'
        ];

        $response = $this->postJson(route('users.store'), $data);

        $response->assertStatus(201) // Código HTTP 201 significa "Creado"
                 ->assertJson([
                     'curp' => $data['curp'],
                     'rol' => $data['rol'],
                 ]);

        $this->assertDatabaseHas('users', ['curp' => $data['curp']]);
    }

    public function test_obtener_un_usuario(): void
    {
        User::factory()->count(3)->create();
    
        $response = $this->getJson(route('users.index'));

        $response->assertStatus(200)
                ->assertJsonStructure([
                    '*' => ['curp', 'rol', 'created_at', 'updated_at']
                ]);
    }

    
    /**
     * SINUHE
     */
    #[Test]
    public function test_el_componente_test_component_funciona()
    {
        Livewire::test(\App\Http\Livewire\TestComponent::class)
            ->assertSee('Hola desde Livewire')
            ->call('actualizarMensaje')
            ->assertSee('Mensaje actualizado');
    }
}
