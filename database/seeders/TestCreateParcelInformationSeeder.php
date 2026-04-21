<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class TestCreateParcelInformationSeeder extends Seeder
{
    public static $parcelInformationID;
    public static $parcelCategoryID;
    public static $parcelWeightID;
    public static $parcelFareID;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    // Initialize parcel information for testing
    public function initParcelInformation($req): void
    {
        if (config('app.env') !== 'testing') {
            return;
        }

        self::$parcelInformationID = Str::uuid();
        $this->initParcelCategory();

        DB::table('parcel_information')->insert([
            'parcel_category_id' => self::$parcelCategoryID,
            'trip_request_id'    => $req['trip_request_id'],
            'payer'              => $req['payer'] ?? 'sender',
            'weight'             => $req['weight'] ?? 0,
        ]);
    }

    // Initialize parcel category for testing
    public function initParcelCategory(): void
    {
        self::$parcelCategoryID = Str::uuid();
        DB::table('parcel_categories')->insert([
            'id'          => self::$parcelCategoryID,
            'name'        => $this->faker->name(),
            'description' => $this->faker->sentence(),
            'image'       => 0,
            'is_active'   => 1,
        ]);
    }

    // Initialize parcel weight for testing
    public function initParcelWeight(): void
    {
        self::$parcelWeightID = Str::uuid();
        DB::table('parcel_weights')->insert([
            'id'          => self::$parcelWeightID,
            'min_weight'  => 1,
            'max_weight'  => 10,
            'is_active'   => 1,
        ]);
    }

    // Initialize parcel fare for testing
    public function initParcelFare($req): void
    {
        self::$parcelFareID = Str::uuid();
        DB::table('parcel_fares')->insert([
            'id'                       => self::$parcelFareID,
            'zone_id'                  => $req['zone_id'],
            'base_fare'                => $req['base_fare'],
            'base_fare_per_km'         => $req['base_fare_per_km'],
            'cancellation_fee_percent' => 0,
            'min_cancellation_fee'     => 0,
        ]);
    }

    // Initialize parcel fare for testing
    public function initParcelFareParcelWeight($req): void
    {
        DB::table('parcel_fares_parcel_weights')->insert([
            'parcel_fare_id'       => self::$parcelFareID,
            'parcel_weight_id'     => self::$parcelWeightID,
            'parcel_category_id'   => self::$parcelCategoryID,
            'base_fare'            => $req['base_fare'],
            'fare_per_km'          => $req['fare_per_km'],
            'zone_id'              => $req['zone_id'],
        ]);
    }
}
