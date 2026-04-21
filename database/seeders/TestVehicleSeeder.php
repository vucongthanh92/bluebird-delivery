<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Illuminate\Http\UploadedFile;

class TestVehicleSeeder extends Seeder
{
    public static $vehicleID;
    public static $vehicleModelID;
    public static $vehicleCategoryID;
    public static $vehicleBrandID;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void
    {

    }

    public function createVehicle($req): void
    {
        self::$vehicleID = Str::uuid();
        $this->createVehicleAttribute();

        DB::table('vehicles')->insert([
            'id'                     => self::$vehicleID,
            'ref_id'                 => "100000",
            'brand_id'               => self::$vehicleBrandID,
            'model_id'               => self::$vehicleModelID,
            'category_id'            => self::$vehicleCategoryID,
            'licence_plate_number'   => $this->faker->name(),
            'licence_expire_date'    => "2020-05-30",
            'vin_number'             => "98765",
            'transmission'           => "AMT",
            'parcel_weight_capacity' => 10,
            'fuel_type'              => "petrol",
            'ownership'              => 'driver',
            'driver_id'              => $req['driver_id'],
            'documents'              => '["2025-07-16-68771dd89777b.png"]',
            'is_active'              => 1,
        ]);
    }

    // Create vehicle brand, model, and category
    // This method can be used to create all vehicle attributes in one go.
    public function createVehicleAttribute(): void
    {
        $this->createVehicleBrand();
        $this->createVehicleModel();
        $this->createVehicleCategory();
    }

    // Create vehicle brand
    // This method can be used to create a vehicle brand.
    public function createVehicleBrand(): void
    {
        self::$vehicleBrandID = Str::uuid();

        DB::table('vehicle_brands')->insert([
            'id'          => self::$vehicleBrandID,
            'name'        => $this->faker->name(),
            'description' => $this->faker->sentence(),
            'image'       => UploadedFile::fake()->image('test_logo.png'),
            'is_active'   => 1,
        ]);
    }

    // Create vehicle model
    // This method can be used to create a vehicle model with a specific brand.
    public function createVehicleModel(): void
    {
        self::$vehicleModelID = Str::uuid();

        DB::table('vehicle_models')->insert([
            'id'                 => self::$vehicleModelID,
            'name'               => $this->faker->name(),
            'brand_id'           => self::$vehicleBrandID,
            'seat_capacity'      => $this->faker->randomNumber(5),
            'maximum_weight'     => $this->faker->randomNumber(5),
            'hatch_bag_capacity' => $this->faker->randomNumber(5),
            'engine'             => $this->faker->sentence(),
            'image'              => UploadedFile::fake()->image('test_logo.png'),
            'is_active'          => 1,
            'description'        => $this->faker->sentence(),
        ]);
    }

    // Create vehicle category
    // This method can be used to create a vehicle category with a specific type.
    public function createVehicleCategory(): void
    {
        self::$vehicleCategoryID = Str::uuid();

        DB::table('vehicle_categories')->insert([
            'id'          => self::$vehicleCategoryID,
            'name'        => $this->faker->name(),
            'description' => $this->faker->sentence(),
            'image'       => UploadedFile::fake()->image('test_logo.png'),
            'type'        => 'car',
            'is_active'   => 1,
        ]);
    }
}
