<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class DriverGetListTripRequestTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API DriverGetListTripRequestTest
     * ==========================================================
     * 1.1 API Test successful retrieval of trip request list
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_trip_request_success()
    {
        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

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

        // test driver get list trip request
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl .
                $this->appConfig->apiDriverListTripRequest .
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
     * API DriverGetListTripRequestTest
     * ==========================================================
     * 1.2 API Test unauthorized access to ride list
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_trip_request_unauthorized()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverListTripRequest . "?limit=10&offset=1");

        $response->assertStatus(401);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverGetListTripRequestTest
     * ==========================================================
     * 1.3 API Test retrieval of empty trip request list
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_trip_request_empty()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();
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

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // test driver get list trip request
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverListTripRequest . "?limit=10&offset=1");

        // verify assert response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ])->assertJsonCount(0, 'data');
    }
}
