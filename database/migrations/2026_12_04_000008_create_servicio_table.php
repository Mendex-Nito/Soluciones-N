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
            // Valor del servicio por metro cuadrado (COP)
            $table->decimal('precio_m2', 14, 2)->default(0);
            // Ruta de la foto dentro de storage/app/public (ej. servicios/abc123.jpg)
            $table->string('imagen')->nullable();
            $table->string('estado', 25)->default('activo');
        });

        // Materiales que se pueden usar con cada servicio y su valor PARA ese servicio
        Schema::create('servicio_material', function (Blueprint $table) {
            $table->increments('id_servicio_material');
            $table->unsignedInteger('id_servicio');
            $table->string('nombre', 100);
            // Unidad en la que se cobra el material: 'm2' (metro cuadrado) o 'ml' (metro lineal)
            $table->string('unidad', 2)->default('m2');
            // Valor del material por UNA unidad (por m² o por ml, segun la columna "unidad")
            $table->decimal('precio', 14, 2)->default(0);

            // Un servicio no puede tener dos veces el mismo material
            $table->unique(['id_servicio', 'nombre']);
            $table->foreign('id_servicio')->references('id_servicio')->on('servicio')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicio_material');
        Schema::dropIfExists('servicio');
    }
};
