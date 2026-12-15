<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizacion', function (Blueprint $table) {
            $table->increments('id_cotizacion');
            $table->date('fecha')->nullable();
            $table->decimal('total_estimado', 16, 2)->default(0);   // 16 cifras: caben 1.000.000 de m² en varios renglones
            $table->string('estado', 25)->default('pendiente');
            $table->boolean('correo_enviado')->default(false);
            $table->unsignedInteger('id_u');
            $table->foreign('id_u')->references('id_u')->on('usuario')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizacion');
    }
};
