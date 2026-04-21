<?php

namespace Modules\VehicleManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Modules\VehicleManagement\Entities\VehicleModel;

class VehicleModelFactory extends Factory
{
    protected $model = VehicleModel::class;

    public function definition()
    {
        return [
            'id' => $this->faker->uuid(),
            'name' => $this->faker->name(),
            'brand_id' =>$this->faker->uuid(),
            'seat_capacity' => $this->faker->randomNumber(5),
            'maximum_weight' => $this->faker->randomNumber(5),
            'hatch_bag_capacity' => $this->faker->randomNumber(5),
            'engine' => $this->faker->sentence(),
            'short_desc' => $this->faker->sentence(),
            'model_image' => UploadedFile::fake()->image('brand_logo.png'),
            'is_active' => $this->faker->boolean(),
        ];
    }

    public function createVehicleModelReq(): Factory {
        return $this->state([
            'name' => $this->faker->name(),
            'brand_id' =>$this->faker->uuid(),
            'seat_capacity' => $this->faker->randomNumber(5),
            'maximum_weight' => $this->faker->randomNumber(5),
            'hatch_bag_capacity' => $this->faker->randomNumber(5),
            'engine' => $this->faker->sentence(),
            'short_desc' => $this->faker->sentence(),
            'model_image' => UploadedFile::fake()->image('brand_logo.png'),
        ]);
    }
}
