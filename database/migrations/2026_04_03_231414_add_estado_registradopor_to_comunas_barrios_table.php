<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comunas', function (Blueprint $table) {
            $table->string('estado')->default('Activo')->after('numero');
            $table->string('registradopor')->nullable()->after('estado');
        });

        Schema::table('barrios', function (Blueprint $table) {
            $table->string('estado')->default('Activo')->after('geojson_path');
            $table->string('registradopor')->nullable()->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('comunas', function (Blueprint $table) {
            $table->dropColumn(['estado', 'registradopor']);
        });

        Schema::table('barrios', function (Blueprint $table) {
            $table->dropColumn(['estado', 'registradopor']);
        });
    }
};