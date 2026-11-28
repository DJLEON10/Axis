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
        Schema::create('evoluciones_rutas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('habitante_id')->constrained('habitantes')->onDelete('cascade');
            $table->foreignId('encuesta_id')->nullable()->constrained('encuestas_caracterizacion')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('ruta'); // medica, psiquiatrica, psicologica, familiar, laboral
            $table->string('estado_fase')->default('en_proceso'); // pendiente, en_proceso, completada
            $table->text('observaciones');
            $table->dateTime('fecha_intervencion')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evoluciones_rutas');
    }
};
