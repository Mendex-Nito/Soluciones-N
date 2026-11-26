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
        Schema::create('servicio', function (Blueprint $table) {
            $table->integer('id_servicio')->autoIncrement();
            $table->string('nombre', 100)->nullable();
            $table->string('descripcion', 255)->nullable();
            $table->decimal('precio_base', 10, 2)->nullable();
            $table->string('estado', 25)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('servicio');
    }
};
