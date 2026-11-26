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
        Schema::create('cotizacion_servicio', function (Blueprint $table) {
            $table->integer('id_cotizacion');
            $table->integer('id_servicio');
            $table->integer('cantidad')->nullable();
            $table->decimal('precio_unitario', 10, 2)->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();

            $table->primary(['id_cotizacion', 'id_servicio']);

            $table->foreign('id_cotizacion', 'fk_cs_cotizacion')->references('id_cotizacion')->on('cotizacion');
            $table->foreign('id_servicio', 'fk_cs_servicio')->references('id_servicio')->on('servicio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacion_servicio');
    }
};
