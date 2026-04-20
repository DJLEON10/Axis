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
        Schema::table('habitantes', function (Blueprint $table) {
            $table->foreignId('id_location')
                ->nullable()
                ->after('barrio_id')
                ->constrained('locations')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('habitantes', function (Blueprint $table) {
            $table->dropForeign(['id_location']);
            $table->dropColumn('id_location');
        });
    }
};