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
        Schema::create('detalle_orden_ambulatorios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('orden_id')->nullable();
            $table->integer('nro_linea');
            $table->unsignedBigInteger('analisis_id')->nullable();
            $table->date('fecha_registro');
            $table->timestamps();

            $table->foreign('orden_id')->references('id')->on('orden_ambulatorios')->onDelete('set null');
            $table->foreign('analisis_id')->references('id')->on('analises')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_orden_ambulatorios');
    }
};
