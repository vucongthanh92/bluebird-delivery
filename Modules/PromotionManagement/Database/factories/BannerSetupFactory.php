<?php

namespace Modules\PromotionManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\PromotionManagement\Entities\BannerSetup;

class BannerSetupFactory extends Factory
{
    protected $model = BannerSetup::class;

    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-7 days', '+7 days');
        $endDate = fake()->dateTimeBetween($startDate, '+30 days');

        return [
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'time_period' => fake()->randomElement(['morning', 'afternoon', 'evening', 'all_day']),
            'display_position' => fake()->randomElement(['home_top', 'home_middle', 'home_bottom']),
            'redirect_link' => fake()->url(),
            'banner_group' => fake()->randomElement(['customer', 'driver', 'all']),
            'start_date' => $startDate->format('Y-m-d'),
            'end_date' => $endDate->format('Y-m-d'),
            'image' => fake()->imageUrl(1200, 400, 'business'),
            'total_redirection' => 0,
            'is_active' => true,
        ];
    }
}
