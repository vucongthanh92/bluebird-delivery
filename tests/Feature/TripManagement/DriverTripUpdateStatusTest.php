<?php

namespace Tests\Constants;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;

class DriverTripUpdateStatusTest extends TestCase
{
    /** test API Driver Trip Update Status
     * =================================================
     * API DRIVER
     * =================================================
     * 01. API Driver Trip Update Status Cancelled Success
     * @param Request $request
     * @return token string
     * =================================================
     */
    public function test_api_driver_trip_update_status_cancelled_success()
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
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideUpdateStatus, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'status'          => 'cancelled',
            "cancel_reason"   => "test create trip",
            "_method"         => "put"
        ]);

        // Step E: assertions response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_update_200",
            'message'       => "Successfully updated",
        ])->assertJsonStructure([
            'response_code',
            'message',
            'data' => [
                'id',
                'trip_request_id',
                'customer_id',
                'driver_id',
                'pending',
                'accepted',
                'picked_up',
                'ongoing',
                'completed',
                'cancelled',
                'failed',
            ]
        ]);
    }



    /** test API Driver Trip Update Status
     * =================================================
     * API DRIVER
     * =================================================
     * 02. API Driver Trip Update Status Cancelled Unauthenticated
     * @param Request $request
     * @return token string
     * =================================================
     */
    public function test_api_driver_trip_update_status_cancelled_unauthenticated()
    {
        // Step A: create customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step B: create driver and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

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
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideUpdateStatus, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'status'          => 'cancelled',
            "cancel_reason"   => "test create trip",
            "_method"         => "put"
        ]);

        // Step E: assertions response
        $response->assertStatus(401)->assertJson([
            'message'       => "Unauthenticated.",
        ])->assertJsonStructure([
            'message',
        ]);
    }



    /** test API Driver Trip Update Status
     * =================================================
     * API DRIVER
     * =================================================
     * 03. API Driver Trip Update Status Complete Success
     * @param Request $request
     * @return token string
     * =================================================
     */
    public function test_api_driver_trip_update_status_complete_success()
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
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideUpdateStatus, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'status'          => 'completed',
            "_method"         => "put"
        ]);

        // Step E: assertions response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_update_200",
            'message'       => "Successfully updated",
        ])->assertJsonStructure([
            'response_code',
            'message',
            'data' => [
                'id',
                'trip_request_id',
                'customer_id',
                'driver_id',
                'pending',
                'accepted',
                'picked_up',
                'ongoing',
                'completed',
                'cancelled',
                'failed',
            ]
        ]);
    }



    /** test API Driver Trip Update Status
     * =================================================
     * API DRIVER
     * =================================================
     * 04. API Driver Trip Update Status Complete Unauthenticated
     * @param Request $request
     * @return token string
     * =================================================
     */
    public function test_api_driver_trip_update_status_completed_unauthenticated()
    {
        // Step A: create customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step B: create driver and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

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
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideUpdateStatus, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'status'          => 'completed',
            "_method"         => "put"
        ]);

        // Step E: assertions response
        $response->assertStatus(401)->assertJson([
            'message'       => "Unauthenticated.",
        ])->assertJsonStructure([
            'message',
        ]);
    }
}
