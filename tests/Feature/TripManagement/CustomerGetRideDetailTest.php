<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerGetRideDetailTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerGetRideDetailTest
     * ==========================================================
     * 7.1 API Test successful retrieval of ride details
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_ride_detail_success()
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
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

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl .
                str_replace("{trip_id}", (string) $tripRequestSeeder::$tripRequestId, $this->appConfig->apiCustomerGetRideDetails)
        );

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => 'default_200',
            'message' => "Successfully loaded",
        ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetRideDetailTest
     * ==========================================================
     * 7.2 API Test unauthorized access to ride details
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_trip_details_unauthorized()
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
        ]);

        $httpApiUrl = str_replace(
            "{trip_request_id}",
            $tripRequestSeeder::$tripRequestId,
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetRideDetails
        );

        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(401);
        $response->assertJson([
            'message' => "Unauthenticated.",
        ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetRideDetailTest
     * ==========================================================
     * 7.3 API Test invalid trip request ID
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_trip_details_invalid_trip_request_id()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        $invalidTripRequestId = 99999999;

        $httpApiUrl = str_replace(
            "{trip_request_id}",
            $invalidTripRequestId,
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetRideDetails
        );

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "default_404",
                'message' => "Resource not found",
            ]);
    }
}
