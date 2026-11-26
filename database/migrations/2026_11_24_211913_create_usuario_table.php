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
       Schema::create('usuario', function (Blueprint $table) {
            $table->integer('id_u')->autoIncrement();
            $table->string('nombre', 50)->nullable();
            $table->string('correo', 100)->nullable();
            $table->string('contraseña', 25)->nullable();
            $table->string('telefono', 15)->nullable();
            $table->date('fecha_registro')->nullable();
            $table->boolean('estado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
