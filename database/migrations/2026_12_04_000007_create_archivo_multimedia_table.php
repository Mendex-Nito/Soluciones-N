<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('archivo_multimedia', function (Blueprint $table) {
            $table->increments('id_archivo');
            $table->string('tipo_archivo', 50)->nullable();
            $table->string('ruta_archivo');
            $table->string('descripcion')->nullable();
            $table->unsignedInteger('id_publicacion');
            $table->foreign('id_publicacion')->references('id_publicacion')->on('publicacion')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('archivo_multimedia');
    }
};
