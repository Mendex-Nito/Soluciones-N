<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cotizacion_servicio', function (Blueprint $table) {
            $table->unsignedInteger('id_cotizacion');
            $table->unsignedInteger('id_servicio');
            $table->unsignedInteger('cantidad')->default(1);
            $table->decimal('precio_unitario', 14, 2);
            $table->decimal('subtotal', 14, 2);
            $table->primary(['id_cotizacion', 'id_servicio']);
            $table->foreign('id_cotizacion')->references('id_cotizacion')->on('cotizacion')->cascadeOnDelete();
            $table->foreign('id_servicio')->references('id_servicio')->on('servicio')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cotizacion_servicio');
    }
};
