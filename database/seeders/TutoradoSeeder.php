<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tutorado;

class TutoradoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tutorados = [
            [
                'nombres' => 'Luis Alberto',
                'apellidoPaterno' => 'Hernández',
                'apellidoMaterno' => 'Soto',
                'fechaNacimiento' => '2003-05-12',
                'curp' => 'HESL030512HDFNRL09',
                'genero' => 'M',
                'idGrupo' => 1,
                'canalizacion' => false,
                'carrera' => 'Ingeniería en Sistemas',
                'razonesCarrera' => 'Me gusta la tecnología',
                'telefono' => '5512340001',
                'estadoCivil' => 'Soltero/a',
                'email' => 'luis@example.com',
                'municipio' => 'Iztapalapa',
                'estado' => 'CDMX',
                'calleYnumero' => 'Calle 1 #123',
                'codigoPostal' => '09870',
                'discapacidadFisica' => null,
                'enfemerdad' => 'Diabetes',
                'situacionPsicologica' => null,
                'necesidadEspecial' => 'Jugador de fornite',
                'fotoPerfil' => 'Perfil2.png',
            ],
            [
                'nombres' => 'Carlos Iván',
                'apellidoPaterno' => 'Zúñiga',
                'apellidoMaterno' => 'Flores',
                'fechaNacimiento' => '2003-01-15',
                'curp' => 'ZUFC030115HDFLRS04',
                'genero' => 'M',
                'idGrupo' => 1,
                'canalizacion' => false,
                'carrera' => 'Ingeniería Civil',
                'razonesCarrera' => 'Quiero construir obras útiles',
                'telefono' => '5512340004',
                'estadoCivil' => 'Soltero/a',
                'email' => 'carlos@example.com',
                'municipio' => 'Xochimilco',
                'estado' => 'CDMX',
                'calleYnumero' => 'Prolongación División #101',
                'codigoPostal' => '16000',
                'discapacidadFisica' => null,
                'enfemerdad' => null,
                'situacionPsicologica' => null,
                'necesidadEspecial' => null,
                'fotoPerfil' => null,
            ],
            [
                'nombres' => 'Ana Sofía',
                'apellidoPaterno' => 'Martínez',
                'apellidoMaterno' => 'Reyes',
                'fechaNacimiento' => '2002-10-10',
                'curp' => 'MARR021010MDFRYN06',
                'genero' => 'F',
                'idGrupo' => 1,
                'canalizacion' => true,
                'carrera' => 'Medicina',
                'razonesCarrera' => 'Quiero salvar vidas',
                'telefono' => '5512340005',
                'estadoCivil' => 'Soltero/a',
                'email' => 'ana@example.com',
                'municipio' => 'Benito Juárez',
                'estado' => 'CDMX',
                'calleYnumero' => 'Insurgentes Sur #400',
                'codigoPostal' => '03900',
                'discapacidadFisica' => 'Ninguna',
                'enfemerdad' => 'Hipotiroidismo',
                'situacionPsicologica' => 'Estrés académico',
                'necesidadEspecial' => 'Tiempo extra en exámenes',
                'fotoPerfil' => 'Perfil3.png',
            ],
            [
                'nombres' => 'María Fernanda',
                'apellidoPaterno' => 'Cruz',
                'apellidoMaterno' => 'López',
                'fechaNacimiento' => '2002-11-22',
                'curp' => 'RAMC791210HDFMNR07',
                'genero' => 'F',
                'idGrupo' => 2,
                'canalizacion' => true,
                'carrera' => 'Psicología',
                'razonesCarrera' => 'Quiero ayudar a las personas',
                'telefono' => '5512340002',
                'estadoCivil' => 'Soltero/a',
                'email' => 'maria@example.com',
                'municipio' => 'Tlalpan',
                'estado' => 'CDMX',
                'calleYnumero' => 'Av. 2 #456',
                'codigoPostal' => '14300',
                'discapacidadFisica' => 'Ninguna',
                'enfemerdad' => 'Asma',
                'situacionPsicologica' => null,
                'necesidadEspecial' => null,
                'fotoPerfil' => null,
            ],
            [
                'nombres' => 'Jorge Andrés',
                'apellidoPaterno' => 'Mendoza',
                'apellidoMaterno' => 'Ramírez',
                'fechaNacimiento' => '2004-08-30',
                'curp' => 'FEGL900322MDFLRL03',
                'genero' => 'M',
                'idGrupo' => 3,
                'canalizacion' => false,
                'carrera' => 'Arquitectura',
                'razonesCarrera' => 'Interés en diseño y arte',
                'telefono' => '5512340003',
                'estadoCivil' => 'Soltero/a',
                'email' => 'jorge@example.com',
                'municipio' => 'Coyoacán',
                'estado' => 'CDMX',
                'calleYnumero' => 'Col. del Valle #789',
                'codigoPostal' => '03100',
                'discapacidadFisica' => null,
                'enfemerdad' => null,
                'situacionPsicologica' => 'Ansiedad leve',
                'necesidadEspecial' => null,
                'fotoPerfil' => null,
            ]
        ];

        foreach ($tutorados as $tutorado) {
            Tutorado::create($tutorado);
        }
    }
}
