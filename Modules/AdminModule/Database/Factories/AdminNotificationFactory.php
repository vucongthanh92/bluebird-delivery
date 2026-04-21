<?php

namespace Modules\AdminModule\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\AdminModule\Entities\AdminNotification;

class AdminNotificationFactory extends Factory
{
    protected $model = AdminNotification::class;

    public function definition()
    {
        return [
            'model' => $this->faker->randomElement([
                'Modules\\TripManagement\\Entities\\TripRequest',
                'Modules\\UserManagement\\Entities\\User',
                'Modules\\TransactionManagement\\Entities\\Transaction',
            ]),
            'model_id' => $this->faker->uuid(),
            'message' => $this->faker->sentence(),
            'is_seen' => $this->faker->boolean(),
        ];
    }
}
