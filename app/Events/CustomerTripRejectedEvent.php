<?php

namespace App\Events;

use App\Traits\LogsPusherMessages;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class CustomerTripRejectedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels, LogsPusherMessages;

    public $user;
    public $tripRequest;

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
            new PrivateChannel("bid-rejected.{$this->tripRequest->id}.{$this->user->id}"),
        ];
    }

    public function broadcastAs()
    {
        return "bid-rejected.{$this->tripRequest->id}.{$this->user->id}";
    }

    public function broadcastWith()
    {
        return [
            'id' => $this->user->id,
            'trip_id' => $this->tripRequest->id
        ];
    }
}
