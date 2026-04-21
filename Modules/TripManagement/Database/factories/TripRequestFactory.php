<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\TripRequest;

class TripRequestFactory extends Factory
{
    protected $model = TripRequest::class;

    public function definition(): array
    {
        return [
            'type' => 'ride_request',
            'current_status' => 'pending',
            'estimated_fare' => $this->faker->randomFloat(3, 10, 300),
            'estimated_distance' => $this->faker->randomFloat(2, 1, 25),
            'payment_status' => 'unpaid',
            'map_screenshot' => 'abc.png',
        ];
    }
}
