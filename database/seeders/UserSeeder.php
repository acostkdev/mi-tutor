<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        ['curp' => 'GALA850615HMCRPN08', 'contrasena' => bcrypt('secret1'), 'rol' => 'T'],
        ['curp' => 'RAMC791210HDFMNR07', 'contrasena' => bcrypt('secret2'), 'rol' => 'T'],
        ['curp' => 'FEGL900322MDFLRL03', 'contrasena' => bcrypt('secret3'), 'rol' => 'T'],
    ];

    foreach ($usuarios as $usuario) {
        \App\Models\User::firstOrCreate(
            ['curp' => $usuario['curp']],
            $usuario
        );
    }
    }
}
