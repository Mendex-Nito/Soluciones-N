<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publicacion', function (Blueprint $table) {
            $table->increments('id_publicacion');
            $table->string('titulo', 100);
            $table->text('descripcion')->nullable();
            $table->date('fecha_publicacion')->nullable();
            $table->string('categoria', 100)->nullable();
            $table->string('estado', 25)->default('publicada');
            $table->unsignedInteger('id_u');
            $table->foreign('id_u')->references('id_u')->on('usuario')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publicacion');
    }
};
