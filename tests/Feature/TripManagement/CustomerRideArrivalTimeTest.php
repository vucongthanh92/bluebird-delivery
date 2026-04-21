<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerRideArrivalTimeTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerRideArrivalTimeTest
     * ==========================================================
     * 12.1 API Test successful retrieval of ride arrival time
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_set_arrival_time_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideArrivalTime;

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($httpApiUrl, [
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
     * API CustomerRideArrivalTimeTest
     * ==========================================================
     * 12.2 API Test unauthorized access to ride arrival time
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_set_arrival_time_unauthorized()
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
     * API CustomerRideArrivalTimeTest
     * ==========================================================
     * 12.3 API Test invalid trip request ID
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_set_arrival_time_invalid_trip_request_id()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        $invalidTripRequestId = 99999999;

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideArrivalTime;

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($httpApiUrl, [
            'trip_request_id' => $invalidTripRequestId,
            'arrival_time'    => now()->addMinutes(10)->toDateTimeString(),
        ]);

        $response->assertStatus(403)->assertJson([
            'response_code' => "trip_request_403",
            'message' => "Trip request not found",
        ]);
    }
}
