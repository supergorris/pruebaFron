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
        Schema::create('analises', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_analisis');
            $table->string('descripcion');
            $table->decimal('costo');
            $table->unsignedBigInteger('sub_grupo_id')->nullable();
            $table->timestamps();

            $table->foreign('sub_grupo_id')->references('id')->on('sub_grupos')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analises');
    }
};
