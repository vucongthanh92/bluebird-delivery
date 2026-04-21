<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerGetRideListTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerGetRideListTest
     * ==========================================================
     * 8.1 API Test successful retrieval of ride details
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_ride_list_success()
    {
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
                $this->appConfig->apiCustomerGetRideList .
                "?type=ride_request&limit=20&offset=1&filter=all_time&start=&end="
        );

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => 'default_200',
            'message' => "Successfully loaded",
        ]);
    }


    /** test API Trip Management
     * ==========================================================
     * API CustomerGetRideListTest
     * ==========================================================
     * 8.2 API Test unauthorized access to ride list
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_ride_list_unauthorized()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerGetRideList . "?limit=10&offset=1";

        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(401);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetRideListTest
     * ==========================================================
     * 8.3 API Test empty ride list
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_ride_list_empty()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerGetRideList . "?limit=10&offset=1";

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ])
            ->assertJsonCount(0, 'data');
    }
}
