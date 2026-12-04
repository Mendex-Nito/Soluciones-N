<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hoja_de_vida', function (Blueprint $table) {
            $table->increments('id_cv');
            $table->string('nombre_archivo', 100);
            $table->string('ruta_archivo');
            $table->date('fecha_subida')->nullable();
            $table->string('tipo_archivo', 50)->nullable();
            $table->unsignedInteger('id_postulacion');
            $table->foreign('id_postulacion')->references('id_postulacion')->on('postulacion')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hoja_de_vida');
    }
};
