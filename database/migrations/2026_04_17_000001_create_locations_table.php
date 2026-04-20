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
        Schema::create('locations', function (Blueprint $table) {
            $table->id();
            
            // Relación con el usuario
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Coordenadas GPS
            $table->decimal('latitude', 10, 8);   // Formato: -73.3562
            $table->decimal('longitude', 11, 8);  // Formato: 8.2371
            $table->float('accuracy')->nullable();  // Precisión en metros
            $table->float('speed')->nullable();     // Velocidad en m/s
            $table->float('heading')->nullable();   // Dirección en grados
            
            // Información adicional
            $table->string('device_name')->nullable();  // "iPhone 14", "Samsung S21"
            $table->string('user_agent')->nullable();   // Navegador/dispositivo
            $table->string('address')->nullable();      // Dirección legible (geocoding)
            $table->boolean('is_active')->default(true); // ¿Usuario sigue compartiendo?
            
            // Timestamps
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            
            // Índices para búsquedas rápidas
            $table->index('user_id');
            $table->index('created_at');
            $table->index('is_active');
            $table->index(['latitude', 'longitude']); // Índice compuesto para búsquedas de proximidad
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('locations');
    }
};
