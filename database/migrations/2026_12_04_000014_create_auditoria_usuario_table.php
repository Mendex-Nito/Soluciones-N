<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sin llave foranea a proposito: el historial debe sobrevivir si se borra el usuario.
        Schema::create('auditoria_usuario', function (Blueprint $table) {
            $table->increments('id_aud');
            $table->unsignedInteger('id_u')->nullable()->index();
            $table->string('campo', 50);
            $table->string('valor_anterior', 100)->nullable();
            $table->string('valor_nuevo', 100)->nullable();
            $table->dateTime('fecha')->useCurrent();
            $table->string('usuario_bd', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditoria_usuario');
    }
};
