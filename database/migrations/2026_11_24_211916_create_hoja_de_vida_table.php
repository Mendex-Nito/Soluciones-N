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
        Schema::create('hoja_de_vida', function (Blueprint $table) {
            $table->integer('id_cv')->autoIncrement();
            $table->string('nombre_archivo', 100)->nullable();
            $table->string('ruta_archivo', 255)->nullable();
            $table->date('fecha_subida')->nullable();
            $table->string('tipo_archivo', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hoja_de_vida');
    }
};
