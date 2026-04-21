<?php

namespace Tests\Constants;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;

class DriverTripMatchOtpTest extends TestCase
{
    /** test API Driver Trip Match OTP
     * =========================================================
     * API DRIVER
     * =========================================================
     * 01. API Driver Trip Match OTP Success
     * @param Request $request
     * @return token string
     * =========================================================
     */
    public function test_api_driver_trip_match_otp_success()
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
            'current_status' => 'pending',
            'otp' => '0000',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideMatchOTP, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'otp'             => '0000',
        ]);

        // Step E: assertions response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_store_200",
            'message'       => "Successfully added",
        ])->assertJsonStructure([
            'response_code',
            'message',
        ]);
    }



    /** test API Driver Trip Match OTP
     * =========================================================
     * API DRIVER
     * =========================================================
     * 02. API Driver Trip Not Match OTP Success
     * @param Request $request
     * @return token string
     * =========================================================
     */
    public function test_api_driver_trip_not_match_otp_success()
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
            'current_status' => 'pending',
            'otp' => '0000',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideMatchOTP, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'otp'             => '1111',
        ]);

        // Step E: assertions response
        $response->assertStatus(403)->assertJson([
            'response_code' => "pincode_mismatch_404",
            'message'       => "Pincode is not matched",
        ])->assertJsonStructure([
            'response_code',
            'message',
        ]);
    }



     /** test API Driver Trip Match OTP
     * =========================================================
     * API DRIVER
     * =========================================================
     * 03. API Driver Trip Match OTP Unauthenticated
     * @param Request $request
     * @return token string
     * =========================================================
     */
    public function test_api_driver_trip_match_otp_unauthorized()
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
            'current_status' => 'pending',
            'otp' => '0000',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideMatchOTP, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'otp'             => '0000',
        ]);

        // Step E: assertions response
        $response->assertStatus(401)->assertJson([
            'message'       => "Unauthenticated.",
        ])->assertJsonStructure([
            'message',
        ]);
    }



    /** test API Driver Trip Match OTP
     * =========================================================
     * API DRIVER
     * =========================================================
     * 04. API Driver Trip Match OTP Success
     * @param Request $request
     * @return token string
     * =========================================================
     */
    public function test_api_driver_trip_miss_driver_not_match_otp_fail()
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
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'cancelled',
            'otp' => '0000',
        ]);

        // Step D: call trip-action accept
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideMatchOTP, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'otp'             => '0000',
        ]);

        // Step E: assertions response
        $response->assertStatus(403)->assertJson([
            'response_code' => "match_otp_trip_canceled_403",
            'message'       => "Trip already cancelled",
        ])->assertJsonStructure([
            'response_code',
            'message',
        ]);
    }
}
