<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class DriverRideResumeStatusTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API DriverRideResumeStatusTest
     * ==========================================================
     * 1.1 API Test successful retrieval of ride resume status
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_ride_resume_status_success()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // prepare driver and authenticate
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverLastLocation([
            'latitude' => "22.324206",
            'longitude' => "114.199237",
            'zone_id' => $this->variables->zoneID,
        ]);

        // authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Create an ongoing trip for the customer
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideResumeStatus);

        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideResumeStatusTest
     * ==========================================================
     * 1.2 API Test unauthorized access to ride resume status
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_ride_resume_status_unauthorized()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideResumeStatus);

        // Assert the response
        $response->assertStatus(401);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideResumeStatusTest
     * ==========================================================
     * 11.3 API Test unauthorized access to ride resume status
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_ride_resume_status_no_ongoing_trip()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // prepare driver and authenticate
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverLastLocation([
            'latitude' => "22.324206",
            'longitude' => "114.199237",
            'zone_id' => $this->variables->zoneID,
        ]);

        // authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Create an ongoing trip for the customer
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // No ongoing trip created for this customer

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideResumeStatus;

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(403)
            ->assertJson([
                'response_code' => 'trip_request_403',
                'message' => 'Trip request not found',
            ]);
    }
}
