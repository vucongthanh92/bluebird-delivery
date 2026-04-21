<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerRideUpdateStatusTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerRideUpdateStatusTest
     * ==========================================================
     * 6.1 API Test successful retrieval of drivers near customer
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_update_status_completed_success()
    {
        // Arrange: Tạo customer, driver, trip
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'current_status' => 'ongoing',
        ]);

        $httpApiUrl = str_replace(
            "{trip_request_id}",
            $tripRequestSeeder::$tripRequestId,
            $this->appConfig->restUrl . $this->appConfig->apiCustomerRideUpdateStatus
        );

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($httpApiUrl, [
            'status' => 'completed'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_update_200',
                'message' => 'Successfully updated',
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerRideUpdateStatusTest
     * ==========================================================
     * 6.2 API Test successful retrieval of drivers near customer
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_update_status_cancelled_success()
    {
         // Arrange: Tạo customer, driver, trip
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'current_status' => 'ongoing',
        ]);

        $httpApiUrl = str_replace(
            "{trip_request_id}",
            $tripRequestSeeder::$tripRequestId,
            $this->appConfig->restUrl . $this->appConfig->apiCustomerRideUpdateStatus
        );

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($httpApiUrl, [
            'status' => 'cancelled'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_update_200',
                'message' => 'Successfully updated',
            ]);
    }
}
