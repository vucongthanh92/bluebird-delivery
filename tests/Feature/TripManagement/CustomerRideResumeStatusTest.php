<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;

class CustomerRideResumeStatusTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerRideResumeStatusTest
     * ==========================================================
     * 11.1 API Test successful retrieval of ride resume status
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_ride_resume_status_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Create an ongoing trip for the customer
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
        ]);

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideResumeStatus;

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
     * API CustomerRideResumeStatusTest
     * ==========================================================
     * 11.2 API Test unauthorized access to ride resume status
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_ride_resume_status_unauthorized()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideResumeStatus;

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
     * API CustomerRideResumeStatusTest
     * ==========================================================
     * 11.3 API Test unauthorized access to ride resume status
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_ride_resume_status_no_ongoing_trip()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Create an ongoing trip for the customer
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // No ongoing trip created for this customer

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerRideResumeStatus;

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
            ]);
    }
}
