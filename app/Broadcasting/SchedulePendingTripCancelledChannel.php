<?php

namespace App\Broadcasting;

use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class SchedulePendingTripCancelledChannel
{
     /**
     * Create a new channel instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Authenticate the user's access to the channel.
     */
    public function join(User $user,$id): array|bool
    {
        $tripRequest = TripRequest::find($id);
        return $user->id == $tripRequest->customer_id && $tripRequest->current_status == PENDING;
    }
}
