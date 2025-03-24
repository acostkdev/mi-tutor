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
        Schema::create('tutores', function (Blueprint $table) {
            $table->id('idCuentaTutor');
            $table->string('nombres',30);
            $table->string('apellidoPaterno',20);
            $table->string('apellidoMaterno',20);
            $table->date('fechaNacimiento');
            $table->string('curp',18); //CURP FORANEA
            $table->string('RFC',14)->unique();
            $table->string('genero',12);
            $table->string('cedulaProfesional'); //LLAVE FORANEA DE GRUPOS
            $table->string('especialidad',45);
            $table->string('titulo',50);
            $table->string('telefono',11);
            $table->string('estadoCivil',10);
            $table->string('email',50);
            $table->string('municipio',30);
            $table->string('estado',30);
            $table->string('calleYnumero',70);
            $table->string('codigoPostal',5);
            $table->text('fotoPerfil');
            $table->timestamps();

            $table->foreign('curp')->references('curp')->on('users')->onDelete('cascade');
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutores');
    }
};
