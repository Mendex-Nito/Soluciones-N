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
        Schema::create('notificacion', function (Blueprint $table) {
            $table->integer('id_notificacion')->autoIncrement();
            $table->string('titulo', 100)->nullable();
            $table->string('mensaje', 255)->nullable();
            $table->dateTime('fecha')->nullable();
            $table->boolean('leida')->nullable();
            $table->string('tipo_envio', 50)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notificacion');
    }
};
