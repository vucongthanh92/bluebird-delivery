<?php

namespace Tests\Constants;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;

class DriverTripRequestActionTest extends TestCase
{
    /** test API Bidding Management
     * =================================================
     * API DRIVER
     * =================================================
     * 01. API Driver Trip Action - Accept Bid Trip Request
     * @param Request $request
     * @return token string
     * =================================================
     */
    public function test_api_driver_action_accept_bid_trip_request_success()
    {
        // Step A: create customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step B: create driver and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // Step C: create trip request
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id'            => $this->variables->zoneID,
            'customer_id'        => $customerSeeder::$customerID,
            'actual_fare'        => 50.5,
            'estimated_fare'     => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideTripAction, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'action'          => 'accepted',
            'driver_id'       => $driverSeeder::$driverID,
        ]);

        // Step E: assertions
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_update_200",
            'message'       => "Successfully updated",
        ]);
    }

    /** test API Bidding Management
     * =================================================
     * API DRIVER
     * =================================================
     * 02. API Driver Trip Action - Invalid Action
     * @param Request $request
     * @return token string
     * =================================================
     */
    public function test_api_driver_trip_action_invalid_action()
    {
        // create customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // create driver and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id'            => $this->variables->zoneID,
            'customer_id'        => $customerSeeder::$customerID,
            'actual_fare'        => 50.5,
            'estimated_fare'     => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // call trip-action with invalid action
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideTripAction, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'action'          => 'invalid_action',
        ]);

        // assertions
        $response->assertStatus(403)->assertJson([
            'response_code' => "default_400",
            'message'       => "Invalid or missing information",
        ]);
    }

    /** test API Bidding Management
     * =================================================
     * API DRIVER
     * =================================================
     * 03. API Driver Trip Action - Missing trip_request_id
     * @param Request $request
     * @return token string
     * =================================================
     */
    public function test_api_driver_trip_action_missing_trip_request_id()
    {
        // create customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // create driver and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // call trip-action without trip_request_id
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideTripAction, [
            // intentionally omitted 'trip_request_id'
            'action' => 'accept',
        ]);

        // assertions - validation error expected
        $response->assertStatus(403)->assertJsonFragment([
            'response_code' => "default_400",
        ]);
    }
}
