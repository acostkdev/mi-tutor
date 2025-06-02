<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $usuarios = [
            ['curp' => 'GALA850615HMCRPN08', 'contrasena' => bcrypt('12345678'), 'rol' => 'Profesor'],
            ['curp' => 'RAMC791210HDFMNR07', 'contrasena' => bcrypt('secret2'), 'rol' => 'Profesor'],
            ['curp' => 'FEGL900322MDFLRL03', 'contrasena' => bcrypt('secret3'), 'rol' => 'Profesor'],
            ['curp' => 'ZUFC030115HDFLRS04', 'contrasena' => bcrypt('12345678'), 'rol' => 'Estudiante'],
            ['curp' => 'MARR021010MDFRYN06', 'contrasena' => bcrypt('secret3'), 'rol' => 'Estudiante'],
            ['curp' => 'HESL030512HDFNRL09', 'contrasena' => bcrypt('12345678'), 'rol' => 'Estudiante']];

        foreach ($usuarios as $usuario) {
            User::firstOrCreate(
                ['curp' => $usuario['curp']],
                $usuario
            );
        }
    }
}

