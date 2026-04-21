<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;

class DriverGetRidePaymentTest extends TestCase
{

    /** test API Trip Management
     * ==========================================================
     * API DriverGetRidePaymentTest
     * ==========================================================
     * 1.1 API Test successful retrieval of ride payment details
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_ride_payment_success()
    {
        // init data for customer and driver and login
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init driver data and login as driver
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Create a trip for the customer
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'completed', // or 'ongoing' if payment is allowed
        ]);

        $httpApiUrl = $this->appConfig->restUrl
            . $this->appConfig->apiDriverRidePayment
            . "?trip_request_id=" . $tripRequestSeeder::$tripRequestId
            . "&payment_method=cash"; // or "wallet"

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_update_200",
                'message' => "Successfully updated",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverGetRidePaymentTest
     * ==========================================================
     * 1.2 API Test validation error when missing trip_request_id
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_ride_payment_validation_error_when_missing_trip_request_id()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

         // init driver data and login as driver
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // login as driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // call endpoint without trip_request_id
        $httpApiUrl = $this->appConfig->restUrl
            . $this->appConfig->apiDriverRidePayment;

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        // assert validation error for missing trip_request_id
        $response->assertStatus(400)
            ->assertJson([
                'response_code' => "default_400",
                'message' => "Invalid or missing information",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'errors'
            ])->assertJsonFragment([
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
     * API DriverGetRidePaymentTest
     * ==========================================================
     * 14.3 API Test validation error for invalid payment method
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_ride_payment_validation_error_for_invalid_payment_method()
    {
        // prepare customer + trip
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init driver data and login as driver
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Create a trip for the customer
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 20.0,
            'estimated_fare' => 20.0,
            'estimated_distance' => 2.0,
            'current_status' => 'completed',
        ]);

        // call endpoint with invalid payment_method
        $httpApiUrl = $this->appConfig->restUrl
            . $this->appConfig->apiDriverRidePayment
            . "?trip_request_id=" . $tripRequestSeeder::$tripRequestId
            . "&payment_method=not_a_valid_method";

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        // assert validation error for invalid payment_method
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
                'error_code' => 'payment_method',
                'message' => 'The selected payment method is invalid.'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverGetRidePaymentTest
     * ==========================================================
     * 14.4 API Test validation error for invalid payment method
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_ride_payment_requires_authentication()
    {
        // call endpoint without Authorization header
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 30.0,
            'estimated_fare' => 30.0,
            'estimated_distance' => 3.0,
            'current_status' => 'completed',
        ]);

        $httpApiUrl = $this->appConfig->restUrl
            . $this->appConfig->apiCustomerRidePayment
            . "?trip_request_id=" . $tripRequestSeeder::$tripRequestId
            . "&payment_method=cash";

        $response = $this->withHeaders([
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($httpApiUrl);

        $response->assertStatus(401)
            ->assertJsonStructure([
                'message'
            ]);
    }
}
