<?php
namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class RutaProtegidaTest extends TestCase
{
    /** @test */
    #[Test]
    public function un_usuario_no_autenticado_no_puede_acceder_a_rutas_protegidas()
    {
        // Intentar acceder a una ruta protegida sin autenticación
        $response = $this->get('/dashboard'); // Asumiendo que esta ruta está protegida

        // Verificar que el usuario sea redirigido a la página de login
        $response->assertRedirect('/login'); // Ruta de redirección a login (ajusta la ruta según tu configuración)
    }

}
