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
        Schema::create('notificacion_usuario', function (Blueprint $table) {
            $table->integer('id_u');
            $table->integer('id_notificacion');
            $table->string('Descripcion', 255)->nullable();

            $table->primary(['id_u', 'id_notificacion']);

            $table->foreign('id_u', 'fk_recibe_usuario')->references('id_u')->on('usuario');
            $table->foreign('id_notificacion', 'fk_recibe_notificacion')->references('id_notificacion')->on('notificacion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacion_usuario');
    }
};
