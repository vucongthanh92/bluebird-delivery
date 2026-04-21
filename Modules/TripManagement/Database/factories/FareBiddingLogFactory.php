<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\FareBiddingLog;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class FareBiddingLogFactory extends Factory
{
    protected $model = FareBiddingLog::class;

    public function definition(): array
    {
        $createdAt = now()->toDateTimeString();

        return [
            'trip_request_id' => TripRequest::factory(),
            'driver_id' => User::factory(),
            'customer_id' => User::factory(),
            'bid_fare' => $this->faker->randomFloat(2, 10, 300),
            'is_ignored' => false,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
