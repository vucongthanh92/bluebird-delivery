<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class DriverRideTrackLocationTest extends TestCase
{

    /** test API Trip Management
     * ==========================================================
     * API DriverRideTrackLocationTest
     * ==========================================================
     * 1.1 API Test successful tracking of driver ride location
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_ride_track_location_success()
    {
        // Create customer account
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

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // prepare payload data for tracking
        $payload = [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'latitude' => 22.324500,
            'longitude' => 114.199500,
            'accuracy' => 5.0,
            'zoneId' => $this->variables->zoneID,
        ];

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverRideTrackLocation,
            $payload
        );

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_store_200",
                'message'       => "Successfully added",
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideTrackLocationTest
     * ==========================================================
     * 1.2 API Test validation error when required fields are missing
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_track_location_validation_error_missing_fields()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();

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

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization' => session('driver_token')
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverRideTrackLocation,
            []
        );

        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "default_400",
                'message'       => "Invalid or missing information",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'errors'
            ])
            ->assertJsonFragment([
                'error_code' => "zoneId",
            ])
            ->assertJsonFragment([
                'error_code' => "latitude",
            ])
            ->assertJsonFragment([
                'error_code' => "longitude",
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverRideTrackLocationTest
     * ==========================================================
     * 1.3 API Test validation error when coordinates are invalid
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_driver_track_location_validation_error_invalid_coordinates()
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

        // create trip request data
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
            'latitude' => 'not-a-number',
            'longitude' => 'also-bad',
            'zoneId' => $this->variables->zoneID,
        ];

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization' => session('driver_token')
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverRideTrackLocation,
            $payload
        );

        // Assert the response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_store_200",
                'message'       => "Successfully added",
            ]);
    }
}
