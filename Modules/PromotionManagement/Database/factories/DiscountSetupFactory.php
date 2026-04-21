<?php

namespace Modules\PromotionManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\PromotionManagement\Entities\DiscountSetup;

class DiscountSetupFactory extends Factory
{
    protected $model = DiscountSetup::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-7 days', '+7 days');
        $endDate = fake()->dateTimeBetween($startDate, '+30 days');

        return [
            'title' => fake()->sentence(4),
            'short_description' => fake()->sentence(),
            'terms_conditions' => fake()->paragraph(),
            'image' => fake()->imageUrl(1200, 400, 'business'),
            'zone_discount_type' => 'custom',
            'customer_level_discount_type' => 'custom',
            'customer_discount_type' => 'custom',
            'module_discount_type' => json_encode(['all']),
            'discount_amount_type' => fake()->randomElement(['percentage', 'amount']),
            'limit_per_user' => fake()->numberBetween(1, 20),
            'discount_amount' => fake()->randomFloat(2, 1, 50),
            'max_discount_amount' => fake()->randomFloat(2, 5, 200),
            'min_trip_amount' => fake()->randomFloat(2, 0, 50),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => true,
        ];
    }
}
