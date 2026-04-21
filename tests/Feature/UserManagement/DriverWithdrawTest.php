<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateWithdrawMethodSeeder;

class DriverWithdrawTest extends TestCase
{
    /**
     * =========================================
     * API DRIVER
     * =========================================
     * 01. API Driver Get Withdraw Method
     * /api/driver/withdraw/methods?limit=20&offset=1
     * =========================================
     */
    public function test_api_driver_get_withdraw_method_success()
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call get withdraw method API
        // Note: this step is to ensure that the withdraw method is created in the database
        $seeder = new TestCreateWithdrawMethodSeeder();
        $seeder->initWithdrawMethod();

        // Step 3: call get withdraw method API
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverWithdrawMethod . '?limit=20&offset=1');

        // Step 4: assert response
        $response->assertStatus(200);
        $response->assertJson([
            'response_code' => 'default_200',
            'message' => 'Successfully loaded',
            'limit' => 20,
            'offset' => 1,
        ]);
    }


    /**
     * ==========================================
     * DRIVER WITHDRAW - CREATE REQUEST
     * ==========================================
     * 02. Driver create withdraw request success
     * POST /api/driver/withdraw/request
     * ==========================================
     */
    public function test_driver_create_withdraw_request_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call get withdraw method API
        // Note: this step is to ensure that the withdraw method is created in the database
        $seeder = new TestCreateWithdrawMethodSeeder();
        $withdrawMethodID = $seeder->initWithdrawMethod();

        // Step 4: call create withdraw request API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson($this->appConfig->restUrl . '/api/driver/withdraw/request', [
            'withdraw_method' => $withdrawMethodID,
            'amount'             => 1,
        ]);

        $res->assertStatus(200)->assertJson([
            'response_code' => "withdraw_request_200",
            'message' => "Withdraw request sent for admin approval",
        ]);
    }


    /**
     * ==========================================
     * DRIVER WITHDRAW - GET PENDING REQUESTS
     * ==========================================
     * 03. Driver get pending withdraw requests
     * ==========================================
     */
    public function test_driver_get_pending_withdraw_requests_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call get withdraw method API
        // Note: this step is to ensure that the withdraw method is created in the database
        $seeder = new TestCreateWithdrawMethodSeeder();
        $withdrawMethodID = $seeder->initWithdrawMethod();

        // Step 4: create withdraw request
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl
                . $this->appConfig->apiDriverWithdrawPendingRequest
                . '?limit=20&offset=1'
        );

        // Step 5: assert response
        $res->assertStatus(200)->assertJsonStructure([
            'response_code',
            'message',
            'data',
        ]);
    }


    /**
     * ==========================================
     * DRIVER WITHDRAW METHOD INFO - CREATE
     * ==========================================
     * 04. Driver create withdraw method info
     * POST /api/driver/withdraw-method-info/create
     * ==========================================
     */
    public function test_driver_create_withdraw_method_info_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call get withdraw method API
        // Note: this step is to ensure that the withdraw method is created in the database
        $seeder = new TestCreateWithdrawMethodSeeder();
        $withdrawMethodID = $seeder->initWithdrawMethod();

        // Step 4: call create withdraw method info API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverWithdrawMethodInfoCreate,
            [
                'withdraw_method' => $withdrawMethodID,
                'method_name'          => 'Test Bank',
            ]
        );

        // Step 5: assert response
        $res->assertStatus(200)->assertJsonStructure([
            'response_code',
            'message',
            'data',
        ]);
    }
}
