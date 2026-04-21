<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use MatanYadaev\EloquentSpatial\Objects\Point;
use Modules\TripManagement\Entities\TripRequest;
use Modules\TripManagement\Entities\TripRequestCoordinate;

class TripRequestCoordinateFactory extends Factory
{
    protected $model = TripRequestCoordinate::class;

    public function definition(): array
    {
        return [
            'trip_request_id' => TripRequest::factory(),
            'pickup_coordinates' => new Point(22.324206, 114.199237),
            'pickup_address' => $this->faker->address(),
            'destination_coordinates' => new Point(22.329000, 114.210000),
            'is_reached_destination' => false,
            'destination_address' => $this->faker->address(),
            'intermediate_coordinates' => [[22.326000, 114.203000], [22.327000, 114.206000]],
            'int_coordinate_1' => new Point(22.326000, 114.203000),
            'is_reached_1' => false,
            'int_coordinate_2' => new Point(22.327000, 114.206000),
            'is_reached_2' => false,
            'intermediate_addresses' => [
                ['address' => $this->faker->streetAddress(), 'entrance' => 'Gate 1'],
                ['address' => $this->faker->streetAddress(), 'entrance' => 'Gate 2'],
            ],
            'start_coordinates' => new Point(22.324206, 114.199237),
            'drop_coordinates' => new Point(22.329000, 114.210000),
            'driver_accept_coordinates' => new Point(22.325500, 114.201500),
            'customer_request_coordinates' => new Point(22.324500, 114.200500),
        ];
    }
}
