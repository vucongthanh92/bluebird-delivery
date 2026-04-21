<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\TempTripNotification;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class TempTripNotificationFactory extends Factory
{
    protected $model = TempTripNotification::class;

    public function configure(): static
    {
        return $this->afterMaking(function (TempTripNotification $notification) {
            $notification->timestamps = false;
        });
    }

    public function definition(): array
    {
        return [
            'trip_request_id' => $this->faker->randomElement(TripRequest::pluck('id')->toArray()),
            'user_id' => $this->faker->randomElement(User::pluck('id')->toArray()),
        ];
    }
}
