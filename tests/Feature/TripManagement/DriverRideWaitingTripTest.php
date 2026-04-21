<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class DriverRideWaitingTripTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API DriverRideWaitingTripTest
     * ==========================================================
     * 1.1 API Test successful update ride waiting to 'pause'
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_update_ride_waiting_pause_success()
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
        ])->putJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverRideWaiting,
            [
                'trip_request_id' => $tripRequestSeeder::$tripRequestId,
                'waiting_status' => 'pause',
            ]
        );

        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_update_200",
                'message' => "Successfully updated",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideWaitingTripTest
     * ==========================================================
     * 1.2 API Test unauthorized access to ride waiting to 'pause'
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_update_ride_waiting_pause_unauthorized()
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

        // miss authenticate driver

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
        ])->putJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverRideWaiting,
            [
                'trip_request_id' => $tripRequestSeeder::$tripRequestId,
                'waiting_status' => 'pause',
            ]
        );

        // Assert the response
        $response->assertStatus(401);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideWaitingTripTest
     * ==========================================================
     * 1.3 API Test invalid trip_request_id to ride waiting to 'pause'
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_update_ride_waiting_pause_invalid_trip_request_id()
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
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverRideWaiting,
            [
                'trip_request_id' => 9999999,
                'waiting_status' => 'pause',
            ]
        );

        // Assert the response
        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "trip_request_403",
                'message' => "Trip request not found",
            ]);
    }
}
