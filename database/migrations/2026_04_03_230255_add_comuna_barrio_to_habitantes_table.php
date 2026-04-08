<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('habitantes', function (Blueprint $table) {
            $table->dropColumn('comuna');                                          // borra el texto viejo
            $table->foreignId('comuna_id')->nullable()->constrained()->after('ciudad_id');
            $table->foreignId('barrio_id')->nullable()->constrained()->after('comuna_id');
        });
    }

    public function down(): void
    {
        Schema::table('habitantes', function (Blueprint $table) {
            $table->dropForeign(['comuna_id']);
            $table->dropForeign(['barrio_id']);
            $table->dropColumn(['comuna_id', 'barrio_id']);
            $table->string('comuna')->nullable()->after('ciudad_id'); // restaura si haces rollback
        });
    }
};