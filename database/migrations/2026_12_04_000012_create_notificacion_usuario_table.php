<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificacion_usuario', function (Blueprint $table) {
            $table->unsignedInteger('id_u');
            $table->unsignedInteger('id_notificacion');
            $table->string('Descripcion')->nullable();
            $table->boolean('leida')->default(false);
            $table->primary(['id_u', 'id_notificacion']);
            $table->foreign('id_u')->references('id_u')->on('usuario')->cascadeOnDelete();
            $table->foreign('id_notificacion')->references('id_notificacion')->on('notificacion')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacion_usuario');
    }
};
