<?php

namespace App\Broadcasting;

use Modules\UserManagement\Entities\User;
use Modules\TripManagement\Entities\TripRequest;

class CustomerRideAcceptedChannel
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
    public function join(User $user, $id, $userId): array|bool
    {
        $trip = TripRequest::find($id);
        return $user->id == $userId && $trip;
    }
}
