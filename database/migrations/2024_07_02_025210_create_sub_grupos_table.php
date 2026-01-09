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
        Schema::create('sub_grupos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_subgrupo');
            $table->string('descripcion');
            $table->unsignedBigInteger('examen_id')->nullable();
            $table->timestamps();

            $table->foreign('examen_id')->references('id')->on('examenes')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_grupos');
    }
};
