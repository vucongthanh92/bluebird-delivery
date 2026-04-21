<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateLoyaltyPointSeeder;

class DriverGetLoyaltyPointListTest extends TestCase
{

    /** test API User Management
     * ==========================================================
     * API DriverGetLoyaltyPointListTest
     * ==========================================================
     * 1.1 API Test driver get loyalty point list success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_get_loyalty_point_list_success()
    {
        // Step 1: init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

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
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverLoyaltyPointsList
                . '?limit=20&offset=1'
        );

        // Assert: Check for success response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    '*' => [
                        'user_id',
                        'model',
                        'model_id',
                        'points',
                        "type",
                    ]
                ]
            ]);

        // Assert: Check that drivers are returned
        $responseData = $response->json('data');
        $this->assertCount(1, $responseData);
    }



    /** test API Customer Management
     * ==========================================================
     * API DriverGetLoyaltyPointListTest
     * ==========================================================
     * 1.2 API Test driver get loyalty point list unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_get_loyalty_point_list_unauthorized()
    {
        // Step 1: init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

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
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverLoyaltyPointsList
                . '?limit=20&offset=1'
        );

        // Assert: Should be unauthorized
        $response->assertStatus(401)->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
