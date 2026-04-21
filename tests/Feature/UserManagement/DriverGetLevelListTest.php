<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;

class DriverGetLevelListTest extends TestCase
{

    /** test API User Management
     * ==========================================================
     * API DriverGetLevelListTest
     * ==========================================================
     * 1.1 API Test driver get level list success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_get_level_list_success()
    {
        // Step 1: init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

        // Arrange: Authenticate as a driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 2: Act - Make the API call
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverLevelList);

        // Assert: Check for success response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    'next_level',
                    'current_level',
                    'completed_current_level_target',
                    'level_completed',
                ],
            ]);
    }
}
