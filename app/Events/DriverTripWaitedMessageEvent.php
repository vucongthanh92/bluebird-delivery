<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Traits\LogsPusherMessages;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class DriverTripWaitedMessageEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels, LogsPusherMessages;

    public $tripRequest;

    /**
     * Create a new event instance.
     */
    public function __construct(TripRequest $tripRequest)
    {
        $this->tripRequest = $tripRequest;
        $this->logPusherMessage();
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("trip-waited-message.{$this->tripRequest->id}"),
        ];
    }

    public function broadcastAs()
    {
        return "trip-waited-message.{$this->tripRequest->id}";
    }

    public function broadcastWith()
    {
        return [
            'id'   => $this->tripRequest->id,
            'type' => $this->tripRequest->type
        ];
    }
}
