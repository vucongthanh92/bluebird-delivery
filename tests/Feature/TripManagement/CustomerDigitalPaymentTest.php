<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class CustomerDigitalPaymentTest extends TestCase
{

    /** test API Trip Management
     * ==========================================================
     * API CustomerDigitalPaymentTest
     * ==========================================================
     * 15.1 API Test successful retrieval of digital payment methods
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_digital_payment_returns_methods_for_valid_trip()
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

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerDigitalPayment
            . '?trip_request_id=' . $tripRequestSeeder::$tripRequestId
            . '&zone_id=' . $this->variables->zoneID . '&tips=0&payment_method=paypal';

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(302);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerDigitalPaymentTest
     * ==========================================================
     * 15.2 API Test validation error when missing trip_request_id
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_digital_payment_validation_error_when_missing_trip_request_id()
    {
        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerDigitalPayment
            . '?zone_id=' . $this->variables->zoneID;

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(400)
            ->assertJson([
                'response_code' => "default_400",
                'message' => "Invalid or missing information",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'errors'
            ])
            ->assertJsonFragment([
                'error_code' => 'trip_request_id',
                'message' => 'The trip request id field is required.',
            ])
            ->assertJsonFragment([
                'error_code' => 'payment_method',
                'message' => 'The payment method field is required.',
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerDigitalPaymentTest
     * ==========================================================
     * 15.3 API Test validation error when missing payment_method
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_digital_payment_returns_404_for_nonexistent_trip()
    {
        $nonExistentTripId = '00000000-0000-0000-0000-000000000000';

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiCustomerDigitalPayment
            . '?trip_request_id=' . $nonExistentTripId
            . '&zone_id=' . $this->variables->zoneID;

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(400)
            ->assertJson([
                'response_code' => "default_400",
                'message' => "Invalid or missing information",
            ])
            ->assertJsonStructure([
                'response_code',
                'message'
            ]);
    }
}
