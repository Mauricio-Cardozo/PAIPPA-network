<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Foto opcional de cada oferta. En una artesanía o un elaborado cada feriante
 * hace algo distinto, y la foto del producto no alcanza. Como en productos,
 * la base guarda solo la ruta del archivo dentro del disco «public».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ofertas', function (Blueprint $table) {
            $table->string('imagen')->nullable()->after('punto_retiro_id');
        });
    }

    public function down(): void
    {
        Schema::table('ofertas', function (Blueprint $table) {
            $table->dropColumn('imagen');
        });
    }
};
