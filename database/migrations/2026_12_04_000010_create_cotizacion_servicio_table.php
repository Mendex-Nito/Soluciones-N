<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cada fila es un RENGLON de la cotizacion: un servicio, un material y las medidas pedidas (m² y, si el material se cobra por ml, los ml).
     * Los precios se guardan "congelados" para que cambiar el catalogo no altere cotizaciones viejas.
     */
    public function up(): void
    {
        Schema::create('cotizacion_servicio', function (Blueprint $table) {
            $table->increments('id_detalle');
            $table->unsignedInteger('id_cotizacion');
            $table->unsignedInteger('id_servicio');
            $table->unsignedInteger('id_servicio_material')->nullable();
            $table->string('material', 100)->nullable();                 // nombre del material al cotizar
            $table->string('unidad_material', 2)->nullable();            // 'm2' o 'ml' en que se cobra ese material
            $table->decimal('metros', 10, 2);                            // m² del servicio pedidos
            $table->decimal('cantidad_material', 10, 2)->nullable();     // cantidad de material: m² (igual a "metros") o ml
            $table->decimal('precio_servicio_m2', 14, 2);                // valor del servicio por m² en ese momento
            $table->decimal('precio_material', 14, 2)->default(0);       // valor del material por su unidad (m² o ml) en ese momento
            $table->decimal('subtotal', 16, 2);                          // metros x servicio + cantidad_material x material

            $table->foreign('id_cotizacion')->references('id_cotizacion')->on('cotizacion')->cascadeOnDelete();
            $table->foreign('id_servicio')->references('id_servicio')->on('servicio')->restrictOnDelete();
            $table->foreign('id_servicio_material')->references('id_servicio_material')->on('servicio_material')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizacion_servicio');
    }
};
