<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerRideTrackLocationTest extends TestCase
{

    /** test API Trip Management
     * ==========================================================
     * API CustomerRideTrackLocationTest
     * ==========================================================
     * 16.1 API Test successful tracking of customer ride location
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_ride_track_location_success()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        $this->actingAs($customerInfo, 'api');

        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverLastLocation([
            'latitude' => "22.324206",
            'longitude' => "114.199237",
            'zone_id' => $this->variables->zoneID,
        ]);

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
            'latitude' => 22.324500,
            'longitude' => 114.199500,
            'accuracy' => 5.0,
            'zoneId' => $this->variables->zoneID,
        ];

        $url = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideTrackLocation;

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($url, $payload);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_store_200",
                'message'       => "Successfully added",
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerRideTrackLocationTest
     * ==========================================================
     * 16.2 API Test validation error when required fields are missing
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_track_location_validation_error_missing_fields()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        $url = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideTrackLocation;

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($url, []); // missing required fields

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
     * API CustomerRideTrackLocationTest
     * ==========================================================
     * 16.3 API Test validation error when coordinates are invalid
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_track_location_validation_error_invalid_coordinates()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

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

        $url = $this->appConfig->restUrl . '/customer/ride/track-location';

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($url, $payload);

        $response->assertStatus(404)
            ->assertJson([
                'response_code' => "default_404",
                'message'       => "Resource not found",
            ]);
    }
}
