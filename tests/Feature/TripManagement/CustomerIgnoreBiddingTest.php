<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerIgnoreBiddingTest extends TestCase
{
    /** test API Bidding Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 1 API Customer Ignore Bidding of Trip Request Success
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_bidding_of_trip_request_success()
    {
        // Step 1: Set up the environment and initialize data
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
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

        // Step 2: Create a trip request with fare bidding
        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreBidding, [
            'bidding_id' => $tripRequestSeeder::$fareBiddingId,
        ]);

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message'       => "Successfully loaded",
        ]);

        // verify database
        $this->assertDatabaseHas('fare_biddings', [
            'id' => $tripRequestSeeder::$fareBiddingId,
            'is_ignored' => 1,
        ]);
    }



    /** test API Bidding Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 2 API Customer Ignore Bidding - Missing Bidding ID
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_bidding_missing_bidding_id()
    {
        // Step 1: Set up the environment and initialize data
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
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

        // Step 2: Attempt to ignore bidding without providing bidding_id
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreBidding, []);
        $response->assertStatus(403)->assertJson([
            'response_code' => "default_400",
            'message'       => "Invalid or missing information",
        ]);

        $errors = $response->json('errors');
        $this->assertCount(1, $errors);
    }

    /** test API Bidding Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 3 API Customer Ignore Bidding - Bidding Not Found
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_bidding_bidding_not_found()
    {
        // Step 1: Set up the environment and initialize data
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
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

        // Step 2: Attempt to ignore a bidding that does not exist
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreBidding, [
            'bidding_id' => 'non-existent-id',
        ]);

        $response->assertStatus(403)->assertJson([
            'response_code' => "driver_bid_not_found_403",
            'message'       => "Driver cancel the bid or bid not available for this ride",
        ]);
    }

    /** test API Bidding Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 4 API Customer Ignore Bidding - Unauthorized Access
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_bidding_unauthorized()
    {
        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreBidding, [
            'bidding_id' => 'any-id',
        ]);
        $response->assertStatus(401);
    }
}
