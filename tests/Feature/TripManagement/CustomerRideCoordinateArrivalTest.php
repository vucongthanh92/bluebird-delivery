<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerRideCoordinateArrivalTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerRideCoordinateArrivalTest
     * ==========================================================
     * 13.1 API Test successful setting of ride coordinates
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_set_coordinate_arrival_success()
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

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideCoordinateArrival;

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($httpApiUrl, [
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
     * API CustomerRideCoordinateArrivalTest
     * ==========================================================
     * 13.2 API Test unauthorized setting of ride coordinates
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_set_coordinate_arrival_unauthorized()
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

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideCoordinateArrival;

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($httpApiUrl, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'is_reached'      => 'coordinate_1',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'message' => "Unauthenticated.",
            ]);
    }
}
