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
        Schema::create('orden_ambulatorios', function (Blueprint $table) {
            $table->id();
            $table->date('fecha');
            $table->integer('numero');
            $table->string('codigo_amb_hosp');
            $table->unsignedBigInteger('paciente_id');
            $table->double('sub_total')->nullable();
            $table->double('descuento')->nullable();
            $table->double('total_orden')->nullable();
            $table->string('observacion')->nullable();
            $table->timestamps();

            $table->foreign('paciente_id')
                    ->references('id')->on('pacientes')
                    ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_ambulatorios');
    }
};
