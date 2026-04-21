<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateLoyaltyPointSeeder;

class DriverConvertLoyaltyPointsTest extends TestCase
{

    /** test API User Management
     * ==========================================================
     * API DriverConvertLoyaltyPointTest
     * ==========================================================
     * 1.1 API Test driver convert loyalty point success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_convert_loyalty_point_success()
    {

        // Step 1: init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverUserAccount([
            'user_id' => $driverSeeder::$driverID,
            'payable_balance' => 71.94,
            'receivable_balance' => 385.65,
            'received_balance' => 7062.79,
            'pending_balance' => 0,
            'wallet_balance' => 0,
        ]);

        // Arrange: Authenticate as a driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // init data driver level
        $loyaltyPoint = new TestCreateLoyaltyPointSeeder();
        $loyaltyPoint->initLoyaltyPointsHistories([
            'user_id' => $driverSeeder::$driverID,
            'model'  => 'user_level',
            'points' => 100,
            'type'   => 'credit',
        ]);

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverLoyaltyPointsConvert,
                [
                    'points' => 50,
                ]
        );

        // Assert: Check for success response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
            ]);
    }



    /** test API Customer Management
     * ==========================================================
     * API DriverGetLoyaltyPointListTest
     * ==========================================================
     * 1.2 API Test driver get loyalty point unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_convert_loyalty_point_unauthorized()
    {

        // Step 1: init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverUserAccount([
            'user_id' => $driverSeeder::$driverID,
            'payable_balance' => 71.94,
            'receivable_balance' => 385.65,
            'received_balance' => 7062.79,
            'pending_balance' => 0,
            'wallet_balance' => 0,
        ]);

        // init data driver level
        $loyaltyPoint = new TestCreateLoyaltyPointSeeder();
        $loyaltyPoint->initLoyaltyPointsHistories([
            'user_id' => $driverSeeder::$driverID,
            'model'  => 'user_level',
            'points' => 100,
            'type'   => 'credit',
        ]);

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverLoyaltyPointsConvert,
            [
                'points' => 50,
            ]
        );

        // Assert: Should be unauthorized
        $response->assertStatus(401)->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
