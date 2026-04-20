<?php

namespace App\Http\Controllers;

use App\Events\LocationUpdated;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LocationController extends Controller
{
    private function resolveDeviceToken(Request $request): string
    {
        return trim((string) $request->input('device_token', ''));
    }

    private function resolveAssignedUser(Request $request): ?User
    {
        $deviceToken = $this->resolveDeviceToken($request);

        if ($deviceToken !== '') {
            $user = User::where('device_token', $deviceToken)->first();

            if ($user) {
                return $user;
            }
        }

        $user = Auth::user();

        if ($user) {
            return $user;
        }

        if ($deviceToken === '') {
            return null;
        }

        return User::where('device_token', $deviceToken)->first();
    }

    /**
     * Actualizar la ubicación del usuario actual
     * POST /api/locations/update
     */
    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'accuracy' => 'nullable|numeric|min:0',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|numeric|between:0,360',
            'device_name' => 'nullable|string|max:100',
            'device_token' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
        ]);

        $deviceToken = $this->resolveDeviceToken($request);
        $user = $this->resolveAssignedUser($request);

        if (! $user) {
            return response()->json([
                'error' => 'El dispositivo no está asignado a ningún usuario. Registra el device_token en la sección Usuarios.',
            ], 422);
        }

        try {
            $locationQuery = Location::query()->where('is_active', true);

            if ($deviceToken !== '') {
                $locationQuery->where('device_token', $deviceToken);
            } else {
                $locationQuery->where('user_id', $user->id);
            }

            $location = $locationQuery->latest('updated_at')->first();

            $payload = [
                'user_id' => $user->id,
                'device_token' => $deviceToken !== '' ? $deviceToken : $location?->device_token,
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'accuracy' => $validated['accuracy'] ?? null,
                'speed' => $validated['speed'] ?? null,
                'heading' => $validated['heading'] ?? null,
                'device_name' => $validated['device_name'] ?? null,
                'user_agent' => $request->header('User-Agent'),
                'address' => $validated['address'] ?? null,
                'is_active' => true,
            ];

            if (! $location) {
                $location = Location::create($payload);
            } else {
                $location->update($payload);
            }

            try {
                $location->loadMissing('user');
                LocationUpdated::dispatch($location);
            } catch (\Throwable $broadcastException) {
                Log::warning('LocationUpdated broadcast failed', [
                    'location_id' => $location->id,
                    'user_id' => $location->user_id,
                    'error' => $broadcastException->getMessage(),
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Ubicación actualizada',
                'data' => $location,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Error al actualizar ubicación: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener todas las ubicaciones activas
     * GET /api/locations/active
     */
    public function getActive(): JsonResponse
    {
        try {
            $locations = Location::getAllActive()->map(function ($location) {
                $location->user_name = $location->user?->name ?? 'Dispositivo';
                $location->tracker_key = (string) ($location->device_token ?: 'location:' . $location->id);

                return $location;
            });

            return response()->json([
                'success' => true,
                'count' => $locations->count(),
                'data' => $locations,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error al obtener ubicaciones: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener ubicación de un usuario específico
     * GET /api/locations/user/{userId}
     */
    public function getUserLocation($userId): JsonResponse
    {
        try {
            $location = Location::where('user_id', $userId)
                ->latest('updated_at')
                ->with('user:id,name,email')
                ->first();

            if (! $location) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay ubicación disponible para este usuario',
                ], 404);
            }

            $location->tracker_key = (string) ($location->device_token ?: 'location:' . $location->id);

            return response()->json([
                'success' => true,
                'user_name' => $location->user?->name,
                'user_email' => $location->user?->email,
                'data' => $location,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Detener de compartir ubicación
     * POST /api/locations/stop
     */
    public function stop(): JsonResponse
    {
        $request = request();
        $deviceToken = $this->resolveDeviceToken($request);
        $user = $this->resolveAssignedUser($request);

        if (! $user && $deviceToken === '') {
            return response()->json([
                'error' => 'El dispositivo no está asignado a ningún usuario. Registra el device_token en la sección Usuarios.',
            ], 422);
        }

        try {
            $stopQuery = Location::query()->where('is_active', true);

            if ($deviceToken !== '') {
                $stopQuery->where('device_token', $deviceToken);
            } elseif ($user) {
                $stopQuery->where('user_id', $user->id);
            }

            $stopQuery->update(['is_active' => false]);

            $locationQuery = Location::query();

            if ($deviceToken !== '') {
                $locationQuery->where('device_token', $deviceToken);
            } elseif ($user) {
                $locationQuery->where('user_id', $user->id);
            }

            $location = $locationQuery->latest('updated_at')->first();

            if ($location) {
                LocationUpdated::dispatch($location);
            }

            return response()->json([
                'success' => true,
                'message' => 'Ubicación detenida',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Obtener historial de ubicaciones de un usuario
     * GET /api/locations/history/{userId}?days=7
     */
    public function getHistory($userId, Request $request): JsonResponse
    {
        try {
            $days = $request->query('days', 7);

            $locations = Location::where('user_id', $userId)
                ->where('created_at', '>=', now()->subDays($days))
                ->orderBy('created_at', 'desc')
                ->paginate(50);

            return response()->json([
                'success' => true,
                'data' => $locations,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
