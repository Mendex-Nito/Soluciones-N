<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servicio', function (Blueprint $table) {
            $table->increments('id_servicio');
            $table->string('nombre', 100);
            $table->text('descripcion')->nullable();
            $table->decimal('precio_base', 14, 2)->default(0);
            // Ruta de la foto dentro de storage/app/public (ej. servicios/abc123.jpg)
            $table->string('imagen')->nullable();
            $table->string('estado', 25)->default('activo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicio');
    }
};
