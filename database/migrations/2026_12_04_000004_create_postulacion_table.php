<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulacion', function (Blueprint $table) {
            $table->increments('id_postulacion');
            $table->date('fecha_envio')->nullable();
            $table->string('estado', 25)->default('enviada');
            $table->string('cargo_aplicado', 100);
            $table->text('observaciones')->nullable();
            $table->unsignedInteger('id_u');
            $table->foreign('id_u')->references('id_u')->on('usuario')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulacion');
    }
};
