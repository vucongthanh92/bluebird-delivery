<?php

namespace Tests\Feature\PromotionManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestPromotionSeeder;

class CustomerCouponTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER BANNER - LIST
     * ==========================================
     * 01. Customer get banner list success
     * GET /api/customer/banner/list
     * ==========================================
     */
    public function test_customer_banner_list_success_200(): void
    {
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForBannerSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'time_period' => 30,
            'display_position' => 'top',
            'redirect_link' => 'in_app',
            'is_active' => 1,
        ]);

        // call API
        $res = $this->getJson($this->appConfig->restUrl . '/api/customer/banner/list');

        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }


    /**
     * ==========================================
     * CUSTOMER BANNER - UPDATE REDIRECTION COUNT
     * ==========================================
     * 02. Customer update banner redirection count
     * POST /api/customer/banner/update-redirection-count
     * ==========================================
     */
    public function test_customer_banner_update_redirection_count_success_200(): void
    {
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForBannerSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'time_period' => 30,
            'display_position' => 'top',
            'redirect_link' => 'in_app',
            'is_active' => 1,
        ]);

        $res = $this->postJson(
            $this->appConfig->restUrl . '/api/customer/banner/update-redirection-count',
            ['banner_id' => $promotionSeeder::$bannerID]
        );

        // assert
        $res->assertStatus(200);
    }


    /**
     * ==========================================
     * CUSTOMER COUPON - LIST
     * ==========================================
     * 03. Customer get coupon list success
     * GET /api/customer/coupon/list
     * ==========================================
     */
    public function test_customer_coupon_list_success_200(): void
    {
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForCouponSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'zone_coupon_type' => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type' => 'all',
            'category_coupon_type' => '["all"]',
            'min_trip_amount' => 100,
            'max_coupon_amount' => 1000,
            'coupon' => 10,
            'amount_type' => 'percentage',
            'coupon_type' => 'default',
            'coupon_code' => 'SUMMER2024',
            'limit' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ]);

        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->getJson($this->appConfig->restUrl . '/api/customer/coupon/list', [
            'limit'  => 10,
            'offset' => 1,
        ]);

        // assert
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }



    /**
     * ==========================================
     * CUSTOMER COUPON - APPLY
     * ==========================================
     * 04. Customer apply coupon success
     * POST /api/customer/coupon/apply
     * ==========================================
     */
    public function test_customer_coupon_apply_success_200(): void
    {
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForCouponSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'zone_coupon_type' => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type' => 'all',
            'category_coupon_type' => '["all"]',
            'min_trip_amount' => 100,
            'max_coupon_amount' => 1000,
            'coupon' => 10,
            'amount_type' => 'percentage',
            'coupon_type' => 'default',
            'coupon_code' => 'SUMMER2024',
            'limit' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ]);

        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with customer user
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->postJson($this->appConfig->restUrl . '/api/customer/coupon/apply', [
            'coupon_code'         => 'SUMMER2024',
            'pickup_coordinates'       => "[22.324206,114.199237]",
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
        ]);

        $res->assertStatus(200);
    }


    /**
     * 05. Customer apply coupon missing zoneId
     */
    public function test_customer_coupon_apply_missing_pickup_coordinates(): void
    {
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForCouponSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'zone_coupon_type' => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type' => 'all',
            'category_coupon_type' => '["all"]',
            'min_trip_amount' => 100,
            'max_coupon_amount' => 1000,
            'coupon' => 10,
            'amount_type' => 'percentage',
            'coupon_type' => 'default',
            'coupon_code' => 'SUMMER2024',
            'limit' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ]);

        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with customer user
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'Authorization'  => session('customer_token'),
        ])->postJson($this->appConfig->restUrl . '/api/customer/coupon/apply', [
            'coupon_code' => 'SUMMER2024',
        ]);

        // assert
        $res->assertStatus(422)
            ->assertJson([
                'message' => 'The pickup coordinates field is required. (and 1 more error)',
                'errors' => [
                    'pickup_coordinates' => ['The pickup coordinates field is required.'],
                    'vehicle_category_id' => ['The vehicle category id field is required.'],
                ],
            ]);
    }
}
