<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class TestCreateCouponSetupSeeder extends Seeder
{
    public static $couponCode;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    public function initDefaultCouponSetup($req): void
    {
        if (config('app.env') !== 'testing') {
            return;
        }

        self::$couponCode = $this->faker->regexify('[A-Za-z0-9]{10}');

        DB::table('coupon_setups')->insert([
            'id'                         => Str::uuid(),
            'name'                       => $this->faker->name(),
            'description'                => $this->faker->sentence(),
            'zone_coupon_type'           => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type'       => 'all',
            'category_coupon_type'       => '["all"]',
            'min_trip_amount'            => 30,
            'max_coupon_amount'          => 20,
            'coupon'                     => 10,
            'amount_type'                => 'percentage',
            'coupon_type'                => 'default',
            'coupon_code'                => self::$couponCode,
            'limit'                      => 9999,
            'start_date'                 => '2024-01-01',
            'end_date'                   => '2027-01-01',
            'total_used'                 => 1,
            'total_amount'               => 31.47,
            'is_active'                  => 1,
        ]);
    }
}
