<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cuántos días puede estar vigente una oferta según el rubro (RN-05).
 * La verdura sigue en 7 días; un dulce o una artesanía no se echan a perder
 * en una semana, así que el administrador puede darles más.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->unsignedSmallInteger('dias_vigencia')->default(7)->after('nombre');
        });
    }

    public function down(): void
    {
        Schema::table('categorias', function (Blueprint $table) {
            $table->dropColumn('dias_vigencia');
        });
    }
};
