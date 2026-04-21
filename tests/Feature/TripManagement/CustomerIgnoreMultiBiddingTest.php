<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerIgnoreMultiBiddingTest extends TestCase
{
    /** test API Bidding Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 1 API Customer Ignore multi Bidding of Trip Request Success
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_multi_bidding_request_success()
    {
        // Step 1: Set up the environment and initialize data
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        $bidding_ids = [];
        for ($i = 0; $i < 5; $i++) {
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

            $bidding_ids[] = $tripRequestSeeder::$fareBiddingId;
        }

        // Step 2: Create a trip request with fare bidding
        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreMultiBidding, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'bidding_ids' => $bidding_ids,
        ]);

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message'       => "Successfully loaded",
        ]);

        // verify database
        foreach ($bidding_ids as $bidding_id) {
            $this->assertDatabaseHas('fare_biddings', [
                'id' => $bidding_id,
                'is_ignored' => 1,
            ]);
        }
    }




    /** test API Bidding Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 2 API Customer Ignore multi Bidding of Trip Request - Missing Trip Request ID
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_multi_bidding_missing_trip_request_id()
    {
        // Step 1: Set up the environment and initialize data
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        $bidding_ids = [];
        for ($i = 0; $i < 5; $i++) {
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

            $bidding_ids[] = $tripRequestSeeder::$fareBiddingId;
        }

        // Step 2: Create a trip request with fare bidding
        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreMultiBidding, [
            'bidding_ids' => $bidding_ids,
        ]);

        // verify assert response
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
     * 3 API Customer Ignore multi Bidding of Trip Request - Have Bidding IDs is Null
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_multi_bidding_have_bidding_ids_is_null()
    {
        // Step 1: Set up the environment and initialize data
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        $bidding_ids = [];
        for ($i = 0; $i < 5; $i++) {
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

            $bidding_ids[] = $tripRequestSeeder::$fareBiddingId;
        }

        // Step 2: Create a trip request with fare bidding
        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreMultiBidding, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'bidding_ids' => null,
        ]);

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message'       => "Successfully loaded",
        ]);
    }



    /** test API Bidding Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 3 API Customer Ignore multi Bidding of Trip Request - Missing Bidding IDs
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_ignore_multi_bidding_missing_bidding_ids()
    {
        // Step 1: Set up the environment and initialize data
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        $bidding_ids = [];
        for ($i = 0; $i < 5; $i++) {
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

            $bidding_ids[] = $tripRequestSeeder::$fareBiddingId;
        }

        // Step 2: Create a trip request with fare bidding
        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideIgnoreMultiBidding, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'bidding_ids' => [],
        ]);

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message'       => "Successfully loaded",
        ]);
    }
}
