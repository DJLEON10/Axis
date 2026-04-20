<?php

namespace App\Events;

use App\Models\Location;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LocationUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Location $location;
    public string $channel;

    /**
     * Crear una nueva instancia del evento
     */
    public function __construct(Location $location, string $channel = 'locations')
    {
        $this->location = $location;
        $this->channel = $channel;
    }

    /**
     * Obtener los canales en los que el evento debe transmitirse.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel($this->channel),
        ];
    }

    /**
     * Nombre del evento para el cliente
     */
    public function broadcastAs(): string
    {
        return 'location.updated';
    }

    /**
     * Datos a enviar al cliente
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->location->id,
            'user_id' => $this->location->user_id,
            'user_name' => $this->location->user->name ?? 'Desconocido',
            'user_email' => $this->location->user->email,
            'latitude' => (float) $this->location->latitude,
            'longitude' => (float) $this->location->longitude,
            'accuracy' => (float) $this->location->accuracy,
            'speed' => (float) $this->location->speed,
            'heading' => (float) $this->location->heading,
            'device_name' => $this->location->device_name,
            'address' => $this->location->address,
            'is_active' => $this->location->is_active,
            'timestamp' => $this->location->updated_at->toIso8601String(),
        ];
    }
}
