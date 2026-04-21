<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\TripRequest;
use Modules\TripManagement\Entities\TripStatus;
use Modules\UserManagement\Entities\User;

class TripStatusFactory extends Factory
{
    protected $model = TripStatus::class;

    public function definition(): array
    {
        return [
            'trip_request_id' => TripRequest::factory(),
            'customer_id' => User::factory(),
            'driver_id' => User::factory(),
            'pending' => now(),
            'accepted' => null,
            'out_for_pickup' => null,
            'picked_up' => null,
            'ongoing' => null,
            'completed' => null,
            'cancelled' => null,
            'failed' => null,
            'note' => null,
        ];
    }
}
