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
        Schema::table('postulacion', function (Blueprint $table) {
        $table->integer('id_u')->nullable();
        $table->foreign('id_u', 'fk_postulacion_usuario')->references('id_u')->on('usuario');
        });

        Schema::table('hoja_de_vida', function (Blueprint $table) {
            $table->integer('id_postulacion')->nullable();
            $table->foreign('id_postulacion', 'fk_hoja_de_vida_postulacion')->references('id_postulacion')->on('postulacion');
        });

        Schema::table('publicacion', function (Blueprint $table) {
            $table->integer('id_u')->nullable();
            $table->foreign('id_u', 'fk_publicacion_usuario')->references('id_u')->on('usuario');
        });

        Schema::table('archivo_multimedia', function (Blueprint $table) {
            $table->integer('id_publicacion')->nullable();
            $table->foreign('id_publicacion', 'fk_archivo_multimedia_publicacion')->references('id_publicacion')->on('publicacion');
        });

        Schema::table('cotizacion', function (Blueprint $table) {
            $table->integer('id_u')->nullable();
            $table->foreign('id_u', 'fk_cotizacion_usuario')->references('id_u')->on('usuario');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizacion', function (Blueprint $table) {
            $table->dropForeign('fk_cotizacion_usuario');
            $table->dropColumn('id_u');
        });

        Schema::table('archivo_multimedia', function (Blueprint $table) {
            $table->dropForeign('fk_archivo_multimedia_publicacion');
            $table->dropColumn('id_publicacion');
        });

        Schema::table('publicacion', function (Blueprint $table) {
            $table->dropForeign('fk_publicacion_usuario');
            $table->dropColumn('id_u');
        });

        Schema::table('hoja_de_vida', function (Blueprint $table) {
            $table->dropForeign('fk_hoja_de_vida_postulacion');
            $table->dropColumn('id_postulacion');
        });

        Schema::table('postulacion', function (Blueprint $table) {
            $table->dropForeign('fk_postulacion_usuario');
            $table->dropColumn('id_u');
        });
    }
};
