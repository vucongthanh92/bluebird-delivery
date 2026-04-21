<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateParcelInformationSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;

class CustomerGetParcelVehicleTest extends TestCase
{
    /** test API Parcel Management
     * ==========================================================
     * API CustomerGetParcelVehicleTest
     * ==========================================================
     * 1.1 API Test successful retrieval of parcel vehicles
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_list_parcel_vehicles_success()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);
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

        // init data for parcel information
        $parcelObj = new TestCreateParcelInformationSeeder();
        $parcelObj->initParcelFare([
            'zone_id'          => $this->variables->zoneID,
            'base_fare'        => 15,
            'base_fare_per_km' => 0,
        ]);
        $parcelObj->initParcelCategory();
        $parcelObj->initParcelWeight();
        $parcelObj->initParcelFareParcelWeight([
            'zone_id'          => $this->variables->zoneID,
            'base_fare'        => 15,
            'fare_per_km' => 0,
        ]);

        // Step 2: prepare body request and call API
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerParcelVehicle
                . '?limit=20&offset=1&weight_id=' . $parcelObj::$parcelWeightID
        );

        // Step 3: Assert - Check the response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }



    /** test API Parcel Management
     * ==========================================================
     * API CustomerGetParcelVehicleTest
     * ==========================================================
     * 1.2 API Test unauthorized retrieval of parcel vehicles
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_parcel_vehicle_list_unauthorized()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();

        // init data for parcel information
        $parcelObj = new TestCreateParcelInformationSeeder();
        $parcelObj->initParcelFare([
            'zone_id'          => $this->variables->zoneID,
            'base_fare'        => 15,
            'base_fare_per_km' => 0,
        ]);
        $parcelObj->initParcelCategory();
        $parcelObj->initParcelWeight();
        $parcelObj->initParcelFareParcelWeight([
            'zone_id'          => $this->variables->zoneID,
            'base_fare'        => 15,
            'fare_per_km' => 0,
        ]);

        // Step 2: prepare body request and call API
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerParcelVehicle
                . '?limit=20&offset=1&weight_id=' . $parcelObj::$parcelWeightID
        );

        // Step 3: Assert - Check the response
        $response->assertStatus(401);
    }
}
