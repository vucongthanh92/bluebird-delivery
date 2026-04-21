<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\TripRequest;
use Modules\TripManagement\Entities\TripRequestTime;

class TripRequestTimeFactory extends Factory
{
    protected $model = TripRequestTime::class;

    public function definition(): array
    {
        return [
            'trip_request_id' => TripRequest::factory(),
            'estimated_time' => $this->faker->randomFloat(2, 5, 60),
            'actual_time' => $this->faker->randomFloat(2, 5, 80),
            'waiting_time' => 0,
            'delay_time' => 0,
            'idle_timestamp' => null,
            'idle_time' => 0,
            'driver_arrival_time' => 0,
            'driver_arrival_timestamp' => null,
            'driver_arrives_at' => null,
            'customer_arrives_at' => null,
        ];
    }
}
