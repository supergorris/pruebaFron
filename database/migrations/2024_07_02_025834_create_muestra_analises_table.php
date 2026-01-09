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
        Schema::create('muestra_analises', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('paciente_id');
            $table->unsignedBigInteger('orden_id');
            $table->string('amb_hosp');
            $table->string('codigo');
            $table->unsignedBigInteger('tipo_muestra_id')->nullable();
            $table->string('estado');
            $table->string('observacion');
            $table->timestamps();

            $table->foreign('paciente_id')->references('id')->on('pacientes');
            $table->foreign('orden_id')->references('id')->on('orden_ambulatorios');
            $table->foreign('tipo_muestra_id')->references('id')->on('tipo_muestras')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('muestra_analises');
    }
};
