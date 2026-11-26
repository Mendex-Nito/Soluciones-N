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
        Schema::create('publicacion', function (Blueprint $table) {
            $table->integer('id_publicacion')->autoIncrement();
            $table->string('titulo', 100)->nullable();
            $table->string('descripcion', 255)->nullable();
            $table->date('fecha_publicacion')->nullable();
            $table->string('categoria', 100)->nullable();
            $table->string('estado', 25)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicacion');
    }
};
