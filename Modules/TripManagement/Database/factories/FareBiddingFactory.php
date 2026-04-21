<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\FareBidding;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class FareBiddingFactory extends Factory
{
    protected $model = FareBidding::class;

    public function definition(): array
    {
        return [
            'trip_request_id' => TripRequest::factory(),
            'driver_id' => User::factory(),
            'customer_id' => User::factory(),
            'bid_fare' => $this->faker->randomFloat(2, 10, 300),
            'is_ignored' => false,
        ];
    }
}
