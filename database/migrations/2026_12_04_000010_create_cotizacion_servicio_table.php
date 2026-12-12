<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cada fila es un RENGLON de la cotizacion: un servicio, un material y los m² pedidos.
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
            $table->decimal('metros', 10, 2);                            // m² pedidos
            $table->decimal('precio_servicio_m2', 14, 2);                // valor del servicio por m² en ese momento
            $table->decimal('precio_material_m2', 14, 2)->default(0);    // valor del material por m² en ese momento
            $table->decimal('subtotal', 14, 2);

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
