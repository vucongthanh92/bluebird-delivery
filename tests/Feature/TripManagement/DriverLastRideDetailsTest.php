<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestCreateCustomerAccountSeeder;

class DriverLastRideDetailsTest extends TestCase
{

    /** test API Trip Management
     * ==========================================================
     * API DriverLastRideDetailsTest
     * ==========================================================
     * 17.1 API Test successful trip request not found
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_last_ride_details_trip_request_not_found()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // prepare driver and authenticate
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverLastLocation([
            'latitude' => "22.324206",
            'longitude' => "114.199237",
            'zone_id' => $this->variables->zoneID,
        ]);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // create a trip assigned to this driver
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        $payload = [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'zone_id'         => $this->variables->zoneID,
            'status'          => 'last_trip',
            'trip_type'       => 'ride_request',
        ];

        $url = $this->appConfig->restUrl . $this->appConfig->apiDriverLastRideDetails;

        // Send the request
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($url, $payload);

        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "trip_request_403",
                'message'       => "Trip request not found",
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverLastRideDetailsTest
     * ==========================================================
     * 17.2 API Test successful
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_last_ride_details_success()
    {
        // Step 1: prepare data customer & driver & trip
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 2: authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: call endpoint
        $payload = [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'zone_id'         => $this->variables->zoneID,
            'status'          => 'last_trip',
            'trip_type'       => 'ride_request',
        ];

        $url = $this->appConfig->restUrl . $this->appConfig->apiDriverLastRideDetails;

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($url, $payload);

        // Assert: should return success payload
        $response->assertStatus(200)
            ->assertJsonFragment([
                'response_code' => 'default_200',
                'message'       => 'Successfully loaded',
            ]);
        $responseData = $response->json();
        $this->assertArrayHasKey('data', $responseData);
    }


    /** test API Trip Management
     * ==========================================================
     * API DriverLastRideDetailsTest
     * ==========================================================
     * 17.3 API Test unauthenticated
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_last_ride_details_unauthenticated()
    {
        // prepare trip
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverVehicle();

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        $payload = [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'zone_id'         => $this->variables->zoneID,
            'status'          => 'last_trip',
            'trip_type'       => 'ride_request',
        ];

        $url = $this->appConfig->restUrl . $this->appConfig->apiDriverLastRideDetails;

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($url, $payload);

        $response->assertStatus(401)
            ->assertJson(['message' => "Unauthenticated."]);
    }


    /** test API Trip Management
     * ==========================================================
     * API DriverLastRideDetailsTest
     * ==========================================================
     * 17.4 API Test invalid payload
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_last_ride_details_invalid_payload()
    {
        // init driver and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // missing trip_request_id
        $payload = [
            'zone_id'   => $this->variables->zoneID,
            'status'    => 'last_trip',
            'trip_type' => 'ride_request',
        ];

        $url = $this->appConfig->restUrl . $this->appConfig->apiDriverLastRideDetails;

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($url, $payload);

        // validation errors return 403 with DEFAULT_400 response code in this project
        $response->assertStatus(200)
            ->assertJsonFragment([
                'response_code' => 'trip_request_403',
                'message'       => 'Trip request not found',
            ]);
    }
}
