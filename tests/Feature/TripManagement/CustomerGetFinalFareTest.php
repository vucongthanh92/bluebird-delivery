<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;

class CustomerGetFinalFareTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerGetFinalFareTest
     * ==========================================================
     * 9.1 API Test successful retrieval of ride details
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_final_fare_success()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverObj::$driverID,
        ]);

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'completed',
        ]);

        $httpApiUrl = $this->appConfig->restUrl
            . $this->appConfig->apiCustomerRideFinalFare
            . "?trip_request_id=" . $tripRequestSeeder::$tripRequestId;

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
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetFinalFareTest
     * ==========================================================
     * 9.2 API Test unauthorized access to ride details
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_final_fare_unauthorized()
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
            'current_status' => 'completed',
        ]);

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideFinalFare . "?trip_request_id=" . $tripRequestSeeder::$tripRequestId;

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
     * API CustomerGetFinalFareTest
     * ==========================================================
     * 9.3 API Test invalid trip request ID
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_final_fare_invalid_trip_request_id()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverObj::$driverID,
        ]);

        $invalidTripRequestId = 99999999;

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideFinalFare . "?trip_request_id=" . $invalidTripRequestId;

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "trip_request_403",
                'message' => "Trip request not found",
            ]);
    }
}
