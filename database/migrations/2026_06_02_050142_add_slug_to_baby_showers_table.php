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
        // Verificamos si la columna 'slug' NO existe en 'baby_showers' antes de crearla
        if (!Schema::hasColumn('baby_showers', 'slug')) {
            Schema::table('baby_showers', function (Blueprint $table) {
                // Añadimos 'slug' después del nombre. unique() evita links duplicados.
                $table->string('slug')->unique()->after('baby_name')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Verificamos si la columna existe antes de intentar borrarla (buena práctica)
        if (Schema::hasColumn('baby_showers', 'slug')) {
            Schema::table('baby_showers', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }
    }
};