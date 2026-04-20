<?php

use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

/**
 * Rutas de API para manejo de ubicaciones en tiempo real
 */

// Rutas públicas (sin autenticación requerida)
Route::prefix('locations')->group(function () {
    // Obtener todas las ubicaciones activas (public - lectura)
    Route::get('/active', [LocationController::class, 'getActive'])
        ->name('locations.active');
    
    // Obtener ubicación de un usuario específico (public - lectura)
    Route::get('/user/{userId}', [LocationController::class, 'getUserLocation'])
        ->name('locations.user');

    // Actualizar ubicación (public - dispositivo con token)
    Route::post('/update', [LocationController::class, 'update'])
        ->name('locations.update');

    // Detener ubicación (public - dispositivo con token)
    Route::post('/stop', [LocationController::class, 'stop'])
        ->name('locations.stop');
});

// 🔒 Rutas protegidas (requieren autenticación web o Sanctum)
Route::middleware(['api', 'auth:sanctum,web'])->group(function () {
    
    Route::prefix('locations')->group(function () {

        // Obtener historial de ubicaciones de un usuario
        Route::get('/history/{userId}', [LocationController::class, 'getHistory'])
            ->name('locations.history');
    });
});
