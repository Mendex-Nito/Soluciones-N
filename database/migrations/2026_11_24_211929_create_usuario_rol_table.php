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
       Schema::create('usuario_rol', function (Blueprint $table) {
            $table->integer('id_u');
            $table->integer('id_rol');
            $table->string('Descripcion', 255)->nullable();

            $table->primary(['id_u', 'id_rol']);

            $table->foreign('id_u', 'fk_tiene_usuario')->references('id_u')->on('usuario');
            $table->foreign('id_rol', 'fk_tiene_rol')->references('id_rol')->on('rol');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuario_rol');
    }
};
