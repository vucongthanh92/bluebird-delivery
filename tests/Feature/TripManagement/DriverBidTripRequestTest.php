<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class DriverBidTripRequestTest extends TestCase
{
    /** test API Bidding Management
     * =========================================
     * API DRIVER
     * =========================================
     * 01. API Driver Bidding Submit Success
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_driver_bidding_submit_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Setp 2: init data driver level and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 4: test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideBid, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'bid_fare'        => 60.5,
        ]);

        // Step 5: verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => 'bidding_action_200',
            'message' => "Bidding action successfully updated",
        ]);
    }



    /** test API Bidding Management
     * =========================================
     * API DRIVER
     * =========================================
     * 02. API Driver Bidding Submit Fail - Bid Too Large
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_driver_bidding_submit_fail_bid_too_large()
    {
        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideBid, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'bid_fare'        => 600.5,
        ]);

        // verify assert response
        $response->assertStatus(403)->assertJson([
            'response_code' => 'actual_fare_too_large_403',
            'message' => 'Your bid is too large.',
        ]);
    }



    /** test API Bidding Management
     * =========================================
     * API DRIVER
     * =========================================
     * 03. API Driver Bidding Submit Fail - Minimum Bid
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_driver_bidding_submit_fail_minimum_bid()
    {
        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideBid, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'bid_fare'        => 30.5,
        ]);

        // verify assert response
        $response->assertStatus(403)->assertJson([
            'response_code' => 'actual_fare_400',
            'message' => 'Minimum bid must 50.5.',
        ]);
    }
}
