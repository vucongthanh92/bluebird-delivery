<?php

namespace Modules\VehicleManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Modules\VehicleManagement\Entities\VehicleCategory;

class VehicleCategoryFactory extends Factory
{
    protected $model = VehicleCategory::class;

    public function definition()
    {
        return [
            'id' => $this->faker->uuid(),
            'name' => $this->faker->name(),
            'description' => $this->faker->sentence(),
            'image' => UploadedFile::fake()->image('image.png'),
            'type' => $this->faker->randomElement(['car', 'motor_bike']),
            'is_active' => $this->faker->boolean(),
        ];
    }

    public function createVehicleCategoryReq(): Factory {
        return $this->state([
            'category_name' => $this->faker->name(),
            'type' => $this->faker->randomElement(['car', 'motor_bike']),
            'short_desc' => $this->faker->sentence(),
            'category_image' => UploadedFile::fake()->image('image.png'),
        ]);
    }
}
