<?php

namespace Tests\Feature\PromotionManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestPromotionSeeder;

class CustomerDiscountTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER DISCOUNT - LIST
     * ==========================================
     * 06. Customer get discount list success
     * GET /api/customer/discount/list
     * ==========================================
     */
    public function test_customer_discount_list_success_200(): void
    {
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForDiscountSetup([
            'title' => 'Summer Sale',
            'short_description' => 'Get ready for summer with our exclusive discounts!',
            'terms_conditions' => 'test',
            'zone_discount_type' => 'custom',
            'customer_level_discount_type' => 'all',
            'customer_discount_type' => 'all',
            'module_discount_type' => '["all"]',
            'discount_amount_type' => 'amount',
            'max_discount_amount' => 1000,
            'discount_amount' => 10,
            'limit_per_user' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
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
        ])->getJson($this->appConfig->restUrl . '/api/customer/discount/list');

        // assert
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }
}
