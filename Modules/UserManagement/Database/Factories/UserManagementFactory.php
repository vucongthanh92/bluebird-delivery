<?php

namespace Modules\UserManagement\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;
use Modules\UserManagement\Entities\User;
use Illuminate\Support\Str;

class UserManagementFactory extends Factory
{
    protected $model = User::class;

    public function definition()
    {
        return [
            'id' => $this->faker->uuid(),
            'full_name' => $this->faker->name(),
            'user_level_id' => $this->faker->uuid(),
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->email(),
            'phone' => $this->faker->phoneNumber(),
            'identification_number' => Str::random(8),
            'identification_type' => 'driving_license',
            'profile_image' => UploadedFile::fake()->image('profile_image.png'),
            'fcm_token' => Str::random(10),
            'loyalty_points' => $this->faker->randomNumber(5),
            'password' => bcrypt(12345678),
            'user_type' => 'driver',
            'role_id' =>  $this->faker->uuid(),
            'remember_token' => Str::random(10),
            'is_active' => $this->faker->boolean(),
            'current_language_key' => 'en',
            'is_temp_blocked' => $this->faker->boolean(),
        ];
    }

    public function createDriverReq(): Factory {
        return $this->state([
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->email(),
            'phone' => $this->faker->numerify('+852########'),
            'identification_number' => Str::random(8),
            'identification_type' => 'driving_license',
            'profile_image' => UploadedFile::fake()->image('profile_image.png'),
            'password' => '12345678',
            'confirm_password' => bcrypt(12345678),
        ]);
    }

    public function createCustomerReq(): Factory {
        return $this->state([
            'first_name' => $this->faker->firstName(),
            'last_name' => $this->faker->lastName(),
            'email' => $this->faker->email(),
            'phone' => $this->faker->numerify('+852########'),
            'identification_number' => Str::random(8),
            'identification_type' => 'driving_license',
            'profile_image' => UploadedFile::fake()->image('profile_image.png'),
            'password' => '12345678',
            'confirm_password' => '12345678',
        ]);
    }

    public function getCustomerPhone()
    {
        return $this->faker->numerify('+852########');
    }

    public function getUpdateDriverReqUnderLimit(): Factory {
        return $this->state([
            'first_name'       => $this->faker->firstName(),
            'last_name'        => $this->faker->lastName(),
            'email'            => $this->faker->email(),
            'profile_image'    => UploadedFile::fake()->create('avatar.jpg', 4120),
            'identity_image_1' => UploadedFile::fake()->create('identity_image_1.jpg', 4120),
            'identity_image_2' => UploadedFile::fake()->create('identity_image_2.jpg', 4120),
        ]);
    }

    public function getUpdateDriverReqOverLimit(): Factory {
        return $this->state([
            'first_name'       => $this->faker->firstName(),
            'last_name'        => $this->faker->lastName(),
            'email'            => $this->faker->email(),
            'profile_image'    => UploadedFile::fake()->create('avatar.jpg', 8120),
            'identity_image_1' => UploadedFile::fake()->create('identity_image_1.jpg', 4120),
            'identity_image_2' => UploadedFile::fake()->create('identity_image_2.jpg', 4120),
        ]);
    }

    public function getAdminUserLogin(): Factory {
        return $this->state([
            'email' => 'admin@admin.com',
            'password' => bcrypt('12345678'),
            'user_type' => 'admin',
            'is_active' => true,
        ]);
    }
}
