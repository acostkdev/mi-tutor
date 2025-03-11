<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tutorados extends Model
{
    protected $table = 'tutorados';
    protected $primaryKey = 'idCuentaTutorado';
    public $timestamps = true;
    protected $fillable = [
        'nombres',
        'apellidoPaterno',
        'apellidoMaterno',
        'fechaNacimiento',
        'curp',
        'genero',
        'idGrupo',
        'canalizacion',
        'carrera',
        'razonesCarrera',
        'telefono',
        'estadoCivil',
        'email',
        'municipio',
        'estado',
        'calleYnumero',
        'codigoPostal',
        'discapacidadFisica',
        'enfemerdad',
        'situacionPsicologica',
        'necesidadEspecial',
        'fotoPerfil'
    ];
}
