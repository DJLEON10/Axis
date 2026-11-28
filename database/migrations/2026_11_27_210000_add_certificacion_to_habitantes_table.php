<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('habitantes', function (Blueprint $table) {
            $table->boolean('proceso_aprobado')->default(false)->after('estado');
            $table->timestamp('fecha_aprobacion')->nullable()->after('proceso_aprobado');
            $table->text('observacion_aprobacion')->nullable()->after('fecha_aprobacion');
            $table->unsignedBigInteger('aprobado_por')->nullable()->after('observacion_aprobacion');

            $table->foreign('aprobado_por')
                  ->references('id')
                  ->on('users')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('habitantes', function (Blueprint $table) {
            $table->dropForeign(['aprobado_por']);
            $table->dropColumn([
                'proceso_aprobado',
                'fecha_aprobacion',
                'observacion_aprobacion',
                'aprobado_por',
            ]);
        });
    }
};
