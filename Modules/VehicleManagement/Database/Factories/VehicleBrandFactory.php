<?php

namespace Modules\VehicleManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Modules\VehicleManagement\Entities\VehicleBrand;

class VehicleBrandFactory extends Factory
{
    protected $model = VehicleBrand::class;

    public function definition()
    {
        return [
            'id' => $this->faker->uuid(),
            'name' => $this->faker->name(),
            'description' => $this->faker->sentence(),
            'image' => UploadedFile::fake()->image('brand_logo.png'),
            'is_active' => $this->faker->boolean(),
        ];
    }

    public function createVehicleBrandReq(): Factory {
        return $this->state([
            'brand_name' => $this->faker->name(),
            'short_desc' => $this->faker->sentence(),
            'brand_logo' => UploadedFile::fake()->image('brand_logo.png'),
        ]);
    }

    public function updateVehicleBrandReq(): Factory {
        return $this->state([
            'brand_name' => $this->faker->name(),
            'short_desc' => $this->faker->sentence(),
        ]);
    }
}
