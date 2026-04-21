<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateWithdrawMethodSeeder;

class DriverWithdrawMethodInfoTest extends TestCase
{
    /**
     * ==========================================
     * DRIVER WITHDRAW METHOD INFO - LIST
     * ==========================================
     * 01. Driver get withdraw method info list
     * GET /api/driver/withdraw-method-info/list
     * ==========================================
     */
    public function test_driver_get_withdraw_method_info_list_success_200(): void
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
        $withdrawSeeder = new TestCreateWithdrawMethodSeeder();
        $withdrawSeeder->initWithdrawMethod();

        // Step 4: call get withdraw method info list API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverWithdrawMethodInfoList
                . '?limit=20&offset=1'
                . '?limit=10&offset=1'
        );

        // Step 5: assert response
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }


    /**
     * ==========================================
     * DRIVER WITHDRAW METHOD INFO - UPDATE
     * ==========================================
     * 02. Driver update withdraw method info
     * POST /api/driver/withdraw-method-info/update/{id}
     * ==========================================
     */
    public function test_driver_update_withdraw_method_info_success_200(): void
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
        $withdrawSeeder = new TestCreateWithdrawMethodSeeder();
        $withdrawMethodID = $withdrawSeeder->initWithdrawMethod();
        $userWithdrawMethodInfoID = $withdrawSeeder->initUserWithdrawMethodInfos([
            'method_name'        => 'My Bank Account',
            'user_id'            => $driverSeeder::$driverID,
            'withdraw_method_id' => $withdrawMethodID,
            'method_info'        => 'test',
            'is_active'          => true,
        ]);

        // Step 4: create withdraw method info to be updated
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson(
            $this->appConfig->restUrl . '/api/driver/withdraw-method-info/update/' . $userWithdrawMethodInfoID,
            [
                'account_number' => '9876543210',
                'method_name' => 'My Bank Account',
                'withdraw_method' => 'user_withdraw_method_infos',
            ]
        );

        // Step 5: assert response
        $res->assertStatus(200);
    }


    /**
     * ==========================================
     * DRIVER WITHDRAW METHOD INFO - DELETE
     * ==========================================
     * 03. Driver delete withdraw method info
     * POST /api/driver/withdraw-method-info/delete/{id}
     * ==========================================
     */
    public function test_driver_delete_withdraw_method_info_success_200(): void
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
        $withdrawSeeder = new TestCreateWithdrawMethodSeeder();
        $withdrawMethodID = $withdrawSeeder->initWithdrawMethod();
        $userWithdrawMethodInfoID = $withdrawSeeder->initUserWithdrawMethodInfos([
            'method_name'        => 'My Bank Account',
            'user_id'            => $driverSeeder::$driverID,
            'withdraw_method_id' => $withdrawMethodID,
            'method_info'        => 'test',
            'is_active'          => true,
        ]);

        // Step 4: create withdraw method info to be deleted
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson(
            $this->appConfig->restUrl . '/api/driver/withdraw-method-info/delete/' . $userWithdrawMethodInfoID
        );

        $res->assertStatus(200);
    }


    /**
     * ==========================================
     * DRIVER WITHDRAW - GET SETTLED REQUESTS
     * ==========================================
     * 04. Driver get settled withdraw requests
     * ==========================================
     */
    public function test_driver_get_settled_withdraw_requests_success_200(): void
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
        $withdrawSeeder = new TestCreateWithdrawMethodSeeder();
        $withdrawMethodID = $withdrawSeeder->initWithdrawMethod();
        $withdrawSeeder->initUserWithdrawMethodInfos([
            'method_name'        => 'My Bank Account',
            'user_id'            => $driverSeeder::$driverID,
            'withdraw_method_id' => $withdrawMethodID,
            'method_info'        => 'test',
            'is_active'          => true,
        ]);

        // Step 4: create withdraw request to be settled
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverWithdrawSettledRequest
                . '?limit=10&offset=1'
        );

        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }
}
