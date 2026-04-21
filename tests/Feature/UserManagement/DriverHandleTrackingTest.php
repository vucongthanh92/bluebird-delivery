<?php

namespace Tests\Feature\UserManagement;

use Database\Seeders\TestCreateCustomerAccountSeeder;
use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateWithdrawMethodSeeder;

class DriverHandleTrackingTest extends TestCase
{
    /**
     * ==========================================
     * DRIVER TIME TRACKING - STORE
     * ==========================================
     * 01. Driver store time tracking success
     * GET /api/driver/time-tracking
     * ==========================================
     */
    public function test_driver_store_time_tracking_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call driver time tracking store API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . '/api/driver/time-tracking');

        // Step 4: assert response
        $res->assertStatus(200);
    }


    /**
     * ==========================================
     * DRIVER TIME TRACKING - ONLINE STATUS
     * ==========================================
     * 02. Driver update online status success
     * POST /api/driver/update-online-status
     * ==========================================
     */
    public function test_driver_update_online_status_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: get token
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson($this->appConfig->restUrl . '/api/driver/update-online-status', [
            'is_online' => true,
        ]);

        // Step 4: assert response
        $res->assertStatus(200);
    }
}
