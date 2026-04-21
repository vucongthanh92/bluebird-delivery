<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;

class DriverRideArrivalTimeTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API DriverRideArrivalTimeTest
     * ==========================================================
     * 1.1 API Test successful retrieval of ride arrival time
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_set_arrival_time_success()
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


        // call API to set arrival time
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideArrivalTime, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'arrival_time'    => now()->addMinutes(10)->toDateTimeString(),
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_update_200',
                'message' => 'Successfully updated',
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideArrivalTimeTest
     * ==========================================================
     * 1.2 API Test unauthorized access to ride arrival time
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_set_arrival_time_unauthorized()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideArrivalTime;

        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($httpApiUrl, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'arrival_time'    => now()->addMinutes(10)->toDateTimeString(),
        ]);

        $response->assertStatus(401);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideArrivalTimeTest
     * ==========================================================
     * 1.3 API Test invalid trip request ID
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_set_arrival_time_invalid_trip_request_id()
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

        $invalidTripRequestId = 99999999;

        // call API to set arrival time
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideArrivalTime, [
            'trip_request_id' => $invalidTripRequestId,
            'arrival_time'    => now()->addMinutes(10)->toDateTimeString(),
        ]);

        // Assert the response
        $response->assertStatus(403)->assertJson([
            'response_code' => "trip_request_403",
            'message' => "Trip request not found",
        ]);
    }
}
