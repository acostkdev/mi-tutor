<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tutorados', function (Blueprint $table) {
            $table->id('idCuentaTutorado');
            $table->string('nombres',30);
            $table->string('apellidoPaterno',20);
            $table->string('apellidoMaterno',20);
            $table->date('fechaNacimiento');
            $table->string('curp',18); //CURP FORANEA
            $table->string('genero',12);
            $table->unsignedBigInteger('idGrupo'); //LLAVE FORANEA DE GRUPOS
            $table->string('canalizacion',45);
            $table->string('carrera',50);
            $table->text('razonesCarrera');
            $table->string('telefono',11);
            $table->string('estadoCivil',10);
            $table->string('email',50);
            $table->string('municipio',30);
            $table->string('estado',30);
            $table->string('calleYnumero',70);
            $table->string('codigoPostal',5);
            $table->string('discapacidadFisica',70);
            $table->string('enfemerdad',70);
            $table->string('situacionPsicologica',70);
            $table->text('necesidadEspecial');
            $table->text('fotoPerfil');
            $table->timestamps();

            $table->foreign('curp')->references('curp')->on('users')->onDelete('cascade');
            $table->foreign('idGrupo')->references('idGrupo')->on('grupos')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutorados');
    }
};
