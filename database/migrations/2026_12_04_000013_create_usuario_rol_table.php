<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_rol', function (Blueprint $table) {
            $table->unsignedInteger('id_u');
            $table->unsignedInteger('id_rol');
            $table->string('Descripcion')->nullable();
            $table->primary(['id_u', 'id_rol']);
            $table->foreign('id_u')->references('id_u')->on('usuario')->cascadeOnDelete();
            $table->foreign('id_rol')->references('id_rol')->on('rol')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_rol');
    }
};
