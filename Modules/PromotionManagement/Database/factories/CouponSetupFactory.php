<?php

namespace Modules\PromotionManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\PromotionManagement\Entities\CouponSetup;

class CouponSetupFactory extends Factory
{
    protected $model = CouponSetup::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-7 days', '+7 days');
        $endDate = fake()->dateTimeBetween($startDate, '+30 days');

        return [
            'name' => fake()->sentence(3),
            'description' => fake()->sentence(),
            'zone_coupon_type' => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type' => 'custom',
            'category_coupon_type' => json_encode(['all']),
            'user_id' => null,
            'user_level_id' => null,
            'min_trip_amount' => fake()->randomFloat(2, 0, 50),
            'max_coupon_amount' => fake()->randomFloat(2, 10, 200),
            'coupon' => fake()->randomFloat(2, 1, 50),
            'amount_type' => fake()->randomElement(['percentage', 'amount']),
            'coupon_type' => 'default',
            'coupon_code' => fake()->unique()->bothify('CPN-######'),
            'limit' => fake()->numberBetween(1, 1000),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'rules' => fake()->sentence(),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ];
    }
}
