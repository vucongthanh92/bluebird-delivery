<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;

class CustomerRideTripActionTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerGetFinalFareTest
     * ==========================================================
     * 10.1 API Test successful retrieval of ride details
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_accept_bidding_of_trip_request_success()
    {
        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step 1: init data customer level
        $customerInfo = $customerSeeder->getCustomerInfo([]);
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
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideTripAction, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'driver_id'       => $driverSeeder::$driverID,
            'action'          => 'accepted',
        ]);

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "bidding_action_200",
            'message' => "Bidding action successfully updated",
        ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetFinalFareTest
     * ==========================================================
     * 10.2 API Test successful rejection of ride bidding
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_reject_bidding_of_trip_request_success()
    {
        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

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
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideTripAction, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'driver_id'       => $driverSeeder::$driverID,
            'action'          => 'rejected',
        ]);

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "bidding_action_200",
            'message'       => "Bidding action successfully updated",
        ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetFinalFareTest
     * ==========================================================
     * 10.3 API Test unauthorized access to trip action
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_trip_action_unauthorized()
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

        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideTripAction, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'driver_id'       => 12345,
            'action'          => 'accepted',
        ]);

        $response->assertStatus(401);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetFinalFareTest
     * ==========================================================
     * 10.4 API Test invalid trip request ID
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_trip_action_invalid_trip_request_id()
    {
        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step 1: init data customer level
        $customerInfo = $customerSeeder->getCustomerInfo([]);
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
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);


        $invalidTripRequestId = 99999999;

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideTripAction, [
            'trip_request_id' => $invalidTripRequestId,
            'driver_id'       => $driverSeeder::$driverID,
            'action'          => 'accepted',
        ]);

        // verify assert response
        $response->assertStatus(403)->assertJson([
            'response_code' => "trip_request_403",
            'message' => "Trip request not found",
        ]);
    }
}
