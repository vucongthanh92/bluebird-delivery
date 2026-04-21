<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;

class DriverRideCoordinateArrivalTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API DriverRideCoordinateArrivalTest
     * ==========================================================
     * 1.1 API Test successful setting of ride coordinates
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_set_coordinate_arrival_success()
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

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiDriverCoordinateArrival, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'is_reached'      => 'coordinate_1',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_update_200',
                'message' => 'Successfully updated',
            ]);
    }


    /** test API Trip Management
     * ==========================================================
     * API DriverRideCoordinateArrivalTest
     * ==========================================================
     * 1.2 API Test unauthorized setting of ride coordinates
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_set_coordinate_arrival_unauthorized()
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

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiDriverCoordinateArrival, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'is_reached'      => 'coordinate_1',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => "Unauthenticated.",
            ]);
    }
}
