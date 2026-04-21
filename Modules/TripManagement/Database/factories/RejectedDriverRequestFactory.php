<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\RejectedDriverRequest;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;

class RejectedDriverRequestFactory extends Factory
{
    protected $model = RejectedDriverRequest::class;

    public function definition(): array
    {
        return [
            'trip_request_id' => TripRequest::factory(),
            'user_id' => User::factory(),
        ];
    }
}
