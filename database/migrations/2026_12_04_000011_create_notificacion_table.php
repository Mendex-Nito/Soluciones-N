<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notificacion', function (Blueprint $table) {
            $table->increments('id_notificacion');
            $table->string('titulo', 100);
            $table->text('mensaje')->nullable();
            $table->dateTime('fecha')->useCurrent();
            $table->string('tipo_envio', 50)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificacion');
    }
};
