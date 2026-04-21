<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerGetListBiddingTest extends TestCase
{
    /** test API Bidding Management
     * =========================================
     * API CustomerGetListBiddingTest
     * =========================================
     * 5.1 API Customer Get List Bidding of Trip Request
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_get_list_bidding_of_trip_request_success()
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

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // test driver bidding submit
        $httpApiUrl = str_replace(
            "{trip_request_id}",
            $tripRequestSeeder::$tripRequestId,
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetListBiding
        ) . "?limit=10&offset=1";

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message' => "Successfully loaded",
        ]);
    }


    /** test API Bidding Management
     * =========================================
     * API CustomerGetListBiddingTest
     * =========================================
     * 5.2 API Customer Get List Bidding of Trip Request Unauthorized
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_get_list_bidding_unauthorized()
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
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetListBiding
        ) . "?limit=10&offset=1";

        // Không truyền Authorization header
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



    /** test API Bidding Management
     * =========================================
     * API CustomerGetListBiddingTest
     * =========================================
     * 5.3 API Customer Get List Bidding of Trip Request Unauthorized
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_get_list_bidding_invalid_trip_request_id()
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
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetListBiding
        ) . "?limit=10&offset=1";

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_200",
                'message' => "Successfully loaded",
            ])
            ->assertJsonCount(0, 'data');
    }
}
