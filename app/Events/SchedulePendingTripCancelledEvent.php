<?php

namespace App\Events;

use App\Traits\LogsPusherMessages;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class SchedulePendingTripCancelledEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels, LogsPusherMessages;

    public $tripRequest;
    /**
     * Create a new event instance.
     */
    public function __construct( TripRequest $tripRequest)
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
            new PrivateChannel("schedule-pending-trip-cancelled.{$this->tripRequest->id}"),
        ];
    }

    public function broadcastAs()
    {
        return "schedule-pending-trip-cancelled.{$this->tripRequest->id}";
    }

    public function broadcastWith()
    {
        return [
            'trip_id'=>$this->tripRequest->id
        ];
    }
}
