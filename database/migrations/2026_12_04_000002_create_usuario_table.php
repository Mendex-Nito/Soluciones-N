<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->increments('id_u');
            $table->string('nombre', 50);
            $table->string('correo', 100)->unique();
            $table->string('password');
            $table->string('telefono', 15)->nullable();
            $table->date('fecha_registro')->nullable();
            $table->boolean('estado')->default(true);
            $table->rememberToken();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
