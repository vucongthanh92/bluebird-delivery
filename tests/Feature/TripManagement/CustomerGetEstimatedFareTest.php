<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Illuminate\Support\Facades\Cache;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestTripFaresSeeder;

class CustomerGetEstimatedFareTest extends TestCase
{

    // Success: Enough data, return estimated fare.
    // Missing required field: Returns error 422/400.
    // Wrong data type: Returns error 422/400.
    // No zoneId passed: Returns error zone_404.
    // No login: Returns error 401.
    // Incorrect zoneId: Returns error zone_404.
    // Edge case: Distance too far, invalid address, etc.

    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 2.1 API Test successful get estimated fare
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_can_get_estimated_fare_success()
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

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
        ]);

        // Step 2: prepare body request and call API
        $payload = [
            'pickup_coordinates'       => "[22.324206,114.199237]",
            'destination_coordinates'  => "[22.324206056622,114.19923707843]",
            'pickup_address'           => "85FX+MM Kai Tak, Hong Kong",
            'destination_address'      => "85FX+MM Kai Tak, Hong Kong",
            "intermediate_coordinates" => null,
            'vehicle_category_id'      => $vehicleObj::$vehicleCategoryID,
            'type'                     => 'ride_request',
            "parcel_weight"            => null,
            "parcel_category_id"       => null
        ];

        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetEstimatedFare,
            $payload
        );

        // Step 3: Assert - Check the response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    [
                        'id',
                        'zone_id',
                        'area_id',
                        'vehicle_category_id',
                        'base_fare',
                        'base_fare_per_km',
                        'fare',
                        'estimated_distance',
                        'estimated_duration',
                        'vehicle_category_type',
                        'estimated_fare',
                        'discount_fare',
                        'discount_amount',
                        'coupon_applicable',
                        'request_type',
                        'encoded_polyline',
                    ]
                ]
            ]);

        $responseData = $response->json('data');
        $this->assertCount(1, $responseData);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 2.2 API Test get estimated fare with missing fields
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_estimated_fare_missing_fields()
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

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
        ]);

        // Step 2: prepare body request and call API
        $payload = [];
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetEstimatedFare,
            $payload
        );

        // Step 3: Assert - Check the response
        $response->assertStatus(403)
            ->assertJsonStructure([
                'response_code',
                'message',
                'errors' => [
                    [
                        'error_code',
                        'message',
                    ]
                ]
            ])->assertJson([
                'response_code' => "default_400",
                'message' => "Invalid or missing information",
                'errors' => [
                    [
                        "error_code" => "pickup_coordinates",
                        'message' => "The pickup coordinates field is required.",
                    ],
                    [
                        "error_code" => "destination_coordinates",
                        'message' => "The destination coordinates field is required."
                    ],
                    [
                        "error_code" => "pickup_address",
                        'message' => "The pickup address field is required."
                    ],
                    [
                        "error_code" => "destination_address",
                        'message' => "The destination address field is required."
                    ],
                    [
                        "error_code" => "type",
                        'message' => "The type field is required."
                    ],
                ],
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 2.3 API Test get estimated fare with unauthorized access
     * @param Request $request
     * @return token string
     * ==========================================================
    */
    public function test_customer_get_estimated_fare_unauthorized()
    {
        $payload = [
            'pickup_latitude' => 22.324206,
            'pickup_longitude' => 114.199237,
            'dropoff_latitude' => 22.325000,
            'dropoff_longitude' => 114.200000,
            'vehicle_category_id' => 1,
            'type' => 'ride_request',
        ];

        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetEstimatedFare,
            $payload
        );

        $response->assertStatus(401);
    }
}
