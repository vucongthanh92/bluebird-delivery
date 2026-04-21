<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Str;
use Modules\PromotionManagement\Entities\BannerSetup;

class TestPromotionSeeder extends Seeder
{
    protected $faker;

    public static $bannerID;
    public static $couponSetupID;
    public static $discountSetupID;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    public function initDataForBannerSetup($req): void
    {
        self::$bannerID = Str::uuid();
        DB::table('banner_setups')->insert([
            'id'             => self::$bannerID,
            'name' => $req['name'] ?? $this->faker->name(),
            'description' => $req['description'] ?? $this->faker->sentence(),
            'time_period' => $req['time_period'] ?? $this->faker->numberBetween(1, 100),
            'display_position' => $req['display_position'] ?? $this->faker->sentence(),
            'redirect_link' => $req['redirect_link'] ?? 'in_app',
            'is_active' => $req['is_active'] ?? 1,
            'created_at'     => now(),
        ]);
    }

    public function initDataForCouponSetup($req): void
    {
        self::$couponSetupID = Str::uuid();

        DB::table('coupon_setups')->insert([
            'id'             => self::$couponSetupID,
            'name' => $req['name'] ?? $this->faker->name(),
            'description' => $req['description'] ?? $this->faker->sentence(),
            'zone_coupon_type' => $req['zone_coupon_type'] ?? 'custom',
            'customer_level_coupon_type' => $req['customer_level_coupon_type'] ?? 'custom',
            'customer_coupon_type' => $req['customer_coupon_type'] ?? 'all',
            'category_coupon_type' => $req['category_coupon_type'] ?? '["all"]',
            'min_trip_amount' => $req['min_trip_amount'] ?? 100,
            'max_coupon_amount' => $req['max_coupon_amount'] ?? 1000,
            'coupon' => $req['coupon'] ?? 10,
            'amount_type' => $req['amount_type'] ?? 'percentage',
            'coupon_type' => $req['coupon_type'] ?? 'default',
            'coupon_code' => $req['coupon_code'] ?? 'vcd1t6dhz5',
            'limit' => $req['limit'] ?? 9999,
            'start_date' => $req['start_date'] ?? now(),
            'end_date' => $req['end_date'] ?? now()->addDays(30),
            'total_used' => $req['total_used'] ?? 0,
            'total_amount' => $req['total_amount'] ?? 0,
            'is_active' => $req['is_active'] ?? 1,
            'created_at'     => now(),
        ]);

    }

    public function initDataForDiscountSetup($req): void
    {
        self::$discountSetupID = Str::uuid();

        DB::table('discount_setups')->insert([
            'id'               => self::$discountSetupID,
            'title'            => $req['title'] ?? $this->faker->name(),
            'short_description' => $req['short_description'] ?? $this->faker->sentence(),
            'terms_conditions' => $req['terms_conditions'] ?? 'test',
            'image' => $req['image'] ?? '2025-09-16-68c93ed1f0549.png',
            'zone_discount_type' => $req['zone_discount_type'] ?? 'custom',
            'customer_level_discount_type' => $req['customer_level_discount_type'] ?? 'all',
            'customer_discount_type' => $req['customer_discount_type'] ?? 'all',
            'module_discount_type' => $req['module_discount_type'] ?? '["all"]',
            'discount_amount_type' => $req['discount_amount_type'] ?? 'amount',
            'limit_per_user' => $req['limit_per_user'] ?? 9999,
            'discount_amount' => $req['discount_amount'] ?? 5,
            'max_discount_amount' => $req['max_discount_amount'] ?? 9999,
            'min_trip_amount' => $req['min_trip_amount'] ?? 0,
            'start_date' => $req['start_date'] ?? now(),
            'end_date' => $req['end_date'] ?? now()->addDays(30),
            'total_used' => $req['total_used'] ?? 3,
            'total_amount' => $req['total_amount'] ?? 15,
            'is_active' => $req['is_active'] ?? 1,
            'created_at'     => now(),
        ]);
    }

    public function initDataForBannerSetups($req)
    {
        BannerSetup::query()->create([
            'name'              => $req['name'] ?? $this->faker->name(),
            'description'       => $req['description'] ?? $this->faker->sentence(),
            'time_period'       => $req['time_period'] ?? now()->addDays(30),
            'display_position'  => $req['display_position'] ?? 'test',
            'redirect_link'     => $req['redirect_link'] ?? 'test',
            'banner_group'      => $req['banner_group'] ?? 'all',
            'start_date'        => $req['start_date'] ?? now(),
            'end_date'          => $req['end_date'] ?? now()->addDays(30),
            'image'             => $req['image'] ?? '2025-09-16-68c93ed1f0549.png',
            'total_redirection' => $req['total_redirection'] ?? 0,
            'is_active'         => $req['is_active'] ?? 1,
            'created_at'        => now(),
            'updated_at'        => now(),
            'deleted_at'        => $req['deleted_at'] ?? null,
        ]);

        return BannerSetup::query()->latest('created_at')->first();
    }
}
