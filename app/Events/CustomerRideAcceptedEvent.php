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

class CustomerRideAcceptedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels, LogsPusherMessages;

    public $tripRequest;
    public $user;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, TripRequest $tripRequest)
    {
        $this->user = $user;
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
            new PrivateChannel("ride-accepted.{$this->tripRequest->id}.{$this->user->id}"),
        ];
    }

    public function broadcastAs()
    {
        return "private-ride-accepted.{$this->tripRequest->id}.{$this->user->id}";
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->user->id,
            'trip_id' => $this->tripRequest->id
        ];
    }
}
