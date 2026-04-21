<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use MatanYadaev\EloquentSpatial\Objects\Point;
use Modules\TripManagement\Entities\RecentAddress;
use Modules\UserManagement\Entities\User;
use Modules\ZoneManagement\Entities\Zone;

class RecentAddressFactory extends Factory
{
    protected $model = RecentAddress::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'zone_id' => Zone::factory()->create(
                [
                    'name' => 'Test Zone',
                ]
            ),
            'pickup_coordinates' => new Point(22.324206, 114.199237),
            'pickup_address' => $this->faker->address(),
            'destination_coordinates' => new Point(22.329000, 114.210000),
            'destination_address' => $this->faker->address(),
        ];
    }
}
