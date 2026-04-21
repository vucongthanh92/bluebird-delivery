<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;

class DriverHandleActivityTest extends TestCase
{
    /**
     * ==========================================
     * DRIVER ACTIVITY - MY ACTIVITY
     * ==========================================
     * 01. Driver get my activity success
     * GET driver get my activity
     * ==========================================
     */
    public function test_driver_get_my_activity_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call driver get my activity API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverMyActivity
                . '?limit=10&offset=1'
        );

        // Step 4: assert response
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }


    /**
     * ==========================================
     * DRIVER ACTIVITY - LEADERBOARD
     * ==========================================
     * 02. Driver get leaderboard success
     * GET /api/driver/activity/leaderboard
     * ==========================================
     */
    public function test_driver_get_leaderboard_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call driver get leaderboard API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverActivityLeaderboard
                . '?limit=10&offset=1&filter=today'
        );

        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }


    /**
     * ==========================================
     * DRIVER ACTIVITY - DAILY INCOME
     * ==========================================
     * 03. Driver get daily income success
     * GET /api/driver/activity/daily-income
     * ==========================================
     */
    public function test_driver_get_daily_income_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call driver get daily income API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverDailyIncome, [
            'date' => date('Y-m-d'),
        ]);

        // Step 4: assert response
        $res->assertStatus(200)
            ->assertJsonStructure([
                'total_income',
                'total_trip',
            ]);
    }


    /**
     * ==========================================
     * DRIVER ACTIVITY - INCOME STATEMENT
     * ==========================================
     * 04. Driver get income statement success
     * ==========================================
     */
    public function test_driver_get_income_statement_success_200(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call driver get income statement API
        $res = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverIncomeStatement
                . '?limit=10&offset=1',
            [
                'year'  => date('Y'),
                'month' => date('m'),
            ]
        );

        // Step 4: assert response
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }
}
