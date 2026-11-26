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
        Schema::create('cotizacion', function (Blueprint $table) {
            $table->integer('id_cotizacion')->autoIncrement();
            $table->date('fecha')->nullable();
            $table->decimal('total_estimado', 10, 2)->nullable();
            $table->string('estado', 25)->nullable();
            $table->boolean('correo_enviado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacion');
    }
};
