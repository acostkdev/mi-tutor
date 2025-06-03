<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asistencia;
use App\Models\Tutorado;
use Illuminate\Support\Carbon;

class AsistenciaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tutorados = Tutorado::all();
        $fechaHoy = Carbon::now()->toDateString();

        foreach ($tutorados as $tutorado) {
            Asistencia::updateOrCreate([
                'idCuentaTutorado' => $tutorado->idCuentaTutorado,
                'asistencia' => $fechaHoy,
            ], []);
        }
    }
}
