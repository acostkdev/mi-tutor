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
        Schema::create('tutorados_actividad', function (Blueprint $table) {
            $table->unsignedBigInteger('idCuentaTutorado');
            $table->unsignedBigInteger('idActividad');
            $table->date('tiempoLimite');
            $table->enum('terminada',['No','Si']);
            $table->text('resultado')->nullable();
            $table->timestamps();

            $table->foreign('idCuentaTutorado')->references('idCuentaTutorado')->on('tutorados')->onDelete('cascade');
            $table->foreign('idActividad')->references('idActividad')->on('actividades')->onDelete('cascade');

            $table->primary(['idCuentaTutorado','idActividad']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutorados_actividad');
    }
};
