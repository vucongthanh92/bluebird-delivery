<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class TestTripFaresSeeder extends Seeder
{
    public static $zoneWiseID;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    public function createTripFares($req): void
    {
        $this->createZoneWiseDefaultTripFare($req);

        DB::table('trip_fares')->insert([
            'id'                             => Str::uuid(),
            'zone_wise_default_trip_fare_id' => self::$zoneWiseID,
            'zone_id'                        => $req['zone_id'],
            'vehicle_category_id'            => $req['vehicle_category_id'],
            'base_fare'                      => 20,
            'base_fare_per_km'               => 10,
            'waiting_fee_per_min'            => 0,
            'cancellation_fee_percent'       => 3,
            'min_cancellation_fee'           => 1,
            'idle_fee_per_min'               => 1,
            'trip_delay_fee_per_min'         => 1,
            'penalty_fee_for_cancel'         => 0,
            'fee_add_to_next'                => 0,
        ]);
    }

    public function createZoneWiseDefaultTripFare($req): void
    {
        self::$zoneWiseID = DB::table('zone_wise_default_trip_fares')->insertGetId([
            'id'                           => Str::uuid(),
            'zone_id'                      => $req['zone_id'],
            'base_fare'                    => 20,
            'base_fare_per_km'             => 10,
            'waiting_fee_per_min'          => 0,
            'cancellation_fee_percent'     => 3,
            'min_cancellation_fee'         => 1,
            'idle_fee_per_min'             => 1,
            'trip_delay_fee_per_min'       => 1,
            'penalty_fee_for_cancel'       => 0,
            'fee_add_to_next'              => 0,
            'category_wise_different_fare' => 1,
        ]);
    }
}
