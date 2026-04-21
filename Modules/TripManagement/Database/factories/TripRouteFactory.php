<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\TripRequest;
use Modules\TripManagement\Entities\TripRoute;

class TripRouteFactory extends Factory
{
    protected $model = TripRoute::class;

    public function definition(): array
    {
        return [
            'trip_request_id' => TripRequest::factory(),
            'coordinates' => null,
        ];
    }
}
