<?php

namespace Modules\UserManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Modules\UserManagement\Entities\UserLevel;

class UserLevelFactory extends Factory
{
    protected $model = UserLevel::class;

    public function definition()
    {
        return [
            'id' => $this->faker->uuid(),
            'sequence' => $this->faker->numberBetween(1, 10),
            'name' => $this->faker->name(),
            'reward_type' => 'loyalty_points',
            'reward_amount' => '100',
            'minimum_ride_complete' => '1',
            'targeted_ride' => '10',
            'targeted_ride_point' => '100',
            'targeted_amount' => null,
            'targeted_amount_point' => null,
            'targeted_cancel' => null,
            'targeted_cancel_point' => null,
            'targeted_review' => null,
            'targeted_review_point' => null,
            'image' => UploadedFile::fake()->image('driver_level_image.png'),
        ];
    }

    public function createDriverLevelReq(): Factory {
        return $this->state([
            'sequence' => $this->faker->numberBetween(1, 10),
            'name' => $this->faker->name(),
            'reward_type' => 'loyalty_points',
            'reward_amount' => '100',
            'minimum_ride_complete' => '1',
            'targeted_ride' => '10',
            'targeted_ride_point' => '100',
            'targeted_amount' => null,
            'targeted_amount_point' => null,
            'targeted_cancel' => null,
            'targeted_cancel_point' => null,
            'targeted_review' => null,
            'targeted_review_point' => null,
            'image' => UploadedFile::fake()->image('driver_level_image.png'),
        ]);
    }

    public function createCustomerLevelReq(): Factory {
        return $this->state([
            'sequence' => $this->faker->numberBetween(1, 10),
            'name' => $this->faker->name(),
            'reward_type' => 'loyalty_points',
            'reward_amount' => '100',
            'minimum_ride_complete' => '1',
            'targeted_ride' => '10',
            'targeted_ride_point' => '100',
            'targeted_amount' => null,
            'targeted_amount_point' => null,
            'targeted_cancel' => null,
            'targeted_cancel_point' => null,
            'targeted_review' => null,
            'targeted_review_point' => null,
            'image' => UploadedFile::fake()->image('driver_level_image.png'),
        ]);
    }

    public function updateCustomerLevelReq(): Factory {
        return $this->state([
            'name' => "customer level updated",
            'reward_type' => 'loyalty_points',
            'reward_amount' => '500',
            'minimum_ride_complete' => '1',
            'targeted_ride' => '100',
            'targeted_ride_point' => '100',
            'minimum_earn_amount' => '1',
            'targeted_amount' => '200',
            'targeted_amount_point' => '200',
            'maximum_cancellation_rate' => '1',
            'targeted_cancel' => '50',
            'targeted_cancel_point' => '50',
            'minimum_review_receive' => '1',
            'targeted_review' => '400',
            'targeted_review_point' => '400',
        ]);
    }
}
