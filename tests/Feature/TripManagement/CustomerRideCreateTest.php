<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestTripFaresSeeder;

use function Laravel\Prompts\clear;

class CustomerRideCreateTest extends TestCase
{

    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 3.1 API test successful create ride request
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_create_ride_request_success()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // init data for vehicle
        $vehicleAttr = new TestVehicleSeeder();
        $vehicleAttr->createVehicleAttribute();

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
        ]);

        // Step 2: prepare body request and call API
        $payload = [
            'pickup_coordinates' => '[22.324206,114.199237]',
            'destination_coordinates' => '[22.324206056622,114.19923707843]',
            'customer_coordinates' => '[22.324206,114.199237]',
            'customer_request_coordinates' => '[22.324206,114.199237]',
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
            'estimated_distance' => '20.03',
            'estimated_time' => '40.47',
            'estimated_fare' => '30',
            'actual_fare' => '30',
            'note' => 'test 1',
            'payment_method' => 'cash',
            'type' => 'ride_request',
            'bid' => true,
            'pickup_address' => '85FX+MM Kai Tak, Hong Kong',
            'destination_address' => 'Hong Kong, Kai Tak, Airside, Kai Tak Station',
            'intermediate_addresses' => "[\n {\n \"address\": \"85FX+MM Kai Tak, Hong Kong\",\n \"entrance\": \"gate 1\"\n },\n {\n \"address\": \"Hong Kong, Kai Tak, Airside, Kai Tak Station\",\n \"entrance\": \"gate 2\"\n }\n]",
            'pickup_entrance' => 'Gate 1',
            'entrance' => 'Gate 2',
            'intermediate_coordinates' => '[[22.325511148905,114.17194124311],[22.337365901628793,114.19650491327049]]',
            'area_id' => null,
            'sender_name' => null,
            'sender_phone' => null,
            'sender_address' => null,
            'receiver_name' => null,
            'receiver_phone' => null,
            'receiver_address' => null,
            'parcel_category_id' => null,
            'weight' => null,
            'payer' => null,
            'encoded_polyline' => '_eggCgp_xTLqJ?o@PaAIk@K[M[Ue@_AmA_A_BOe@Qs@B[EaAG{Ai@SeCHcA?O@w@v@g@`@y@hAW\\QUa@i@Y]]Yg@]iBo@SEmCMiACsCAaBB}@AqA@qAD}AJi@BcA@sBC[@q@L[LYP[^Mp@CNBBDDHLBPCPMRMFQ?]n@CNA^Bj@BLXz@h@z@d@b@rBlAn@l@\\l@Rj@Nl@@NBF@DBBNPVd@Nb@z@|C|@xCXt@P\\j@x@f@j@TPDAJ?JBPJb@MHS?AaAeA'
        ];

        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerRideCreate,
            $payload
        );

        // Step 3: Assert - Check the response
        // Check if the response is successful and contains the expected data
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'trip_request_store_200',
                'message' => 'Trip request successfully placed'
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    'id',
                    'ref_id',
                    'estimated_fare',
                    'actual_fare',
                ]
            ]);

        // Check the database for the new trip request
        $this->assertDatabaseHas('trip_requests', [
            'customer_id' => $customerInfo->id,
            'zone_id' => $this->variables->zoneID,
            'type' => 'ride_request',
            'current_status' => 'pending',
            'estimated_fare' => 30,
            'actual_fare' => 30,
        ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 3.2 API test successful create ride request with missing required fields
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_create_ride_request_missing_required_fields()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // init data for vehicle
        $vehicleAttr = new TestVehicleSeeder();
        $vehicleAttr->createVehicleAttribute();

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
        ]);

        // Step 2: Prepare request data with missing required fields
        $payload = [
            'type' => 'ride_request',
            'note' => 'Test note',
        ];

        // Step 3: Make API call
        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideCreate, $payload);

        // Step 4: Assert validation errors
        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "default_400",
                'message' => "Invalid or missing information",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'errors' => [
                    [
                        'error_code',
                        'message',
                    ]
                ]
            ]);

        $errors = $response->json('errors');
        $this->assertCount(1, $errors);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 3.3 API test create ride request with error too large
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_create_ride_request_error_too_large()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // init data for vehicle
        $vehicleAttr = new TestVehicleSeeder();
        $vehicleAttr->createVehicleAttribute();

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
        ]);

        // Step 2: prepare body request and call API
        $requestData = [
            'pickup_coordinates' => '[22.324206,114.199237]',
            'destination_coordinates' => '[22.324206056622,114.19923707843]',
            'customer_coordinates' => '[22.324206,114.199237]',
            'customer_request_coordinates' => '[22.324206,114.199237]',
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
            'estimated_distance' => '20.03',
            'estimated_time' => '40.47',
            "estimated_fare" => "157.33",
            "actual_fare" => "157.33",
            'note' => 'test 1',
            'payment_method' => 'cash',
            'type' => 'ride_request',
            'bid' => true,
            'pickup_address' => '85FX+MM Kai Tak, Hong Kong',
            'destination_address' => 'Hong Kong, Kai Tak, Airside, Kai Tak Station',
            'intermediate_addresses' => "[\n {\n \"address\": \"85FX+MM Kai Tak, Hong Kong\",\n \"entrance\": \"gate 1\"\n },\n {\n \"address\": \"Hong Kong, Kai Tak, Airside, Kai Tak Station\",\n \"entrance\": \"gate 2\"\n }\n]",
            'pickup_entrance' => 'Gate 1',
            'entrance' => 'Gate 2',
            'intermediate_coordinates' => '[[22.325511148905,114.17194124311],[22.337365901628793,114.19650491327049]]',
            'area_id' => null,
            'sender_name' => null,
            'sender_phone' => null,
            'sender_address' => null,
            'receiver_name' => null,
            'receiver_phone' => null,
            'receiver_address' => null,
            'parcel_category_id' => null,
            'weight' => null,
            'payer' => null,
            'encoded_polyline' => '_eggCgp_xTLqJ?o@PaAIk@K[M[Ue@_AmA_A_BOe@Qs@B[EaAG{Ai@SeCHcA?O@w@v@g@`@y@hAW\\QUa@i@Y]]Yg@]iBo@SEmCMiACsCAaBB}@AqA@qAD}AJi@BcA@sBC[@q@L[LYP[^Mp@CNBBDDHLBPCPMRMFQ?]n@CNA^Bj@BLXz@h@z@d@b@rBlAn@l@\\l@Rj@Nl@@NBF@DBBNPVd@Nb@z@|C|@xCXt@P\\j@x@f@j@TPDAJ?JBPJb@MHS?AaAeA'
        ];

        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerRideCreate,
            $requestData
        );

        // Step 3: Assert - Check the response
        // Check if the response is successful and contains the expected data
        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "actual_fare_too_large_403",
                'message' => "Your bid is too large.",
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 3.4 API test create ride request with invalid type
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_create_ride_request_invalid_type()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // init data for vehicle
        $vehicleAttr = new TestVehicleSeeder();
        $vehicleAttr->createVehicleAttribute();

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
        ]);

        // Step 2: prepare body request and call API
        $payloadInvalid = [
            'pickup_coordinates' => '[22.324206,114.199237]',
            'destination_coordinates' => '[22.324206056622,114.19923707843]',
            'customer_coordinates' => '[22.324206,114.199237]',
            'customer_request_coordinates' => '[22.324206,114.199237]',
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
            'estimated_distance' => '20.03',
            'estimated_time' => '40.47',
            "estimated_fare" => "30",
            "actual_fare" => "30",
            'note' => 'test 1',
            'payment_method' => 'cash',
            'type' => 'invalid_type', // Invalid type
            'bid' => true,
            'pickup_address' => '85FX+MM Kai Tak, Hong Kong',
            'destination_address' => 'Hong Kong, Kai Tak, Airside, Kai Tak Station',
            'intermediate_addresses' => "[\n {\n \"address\": \"85FX+MM Kai Tak, Hong Kong\",\n \"entrance\": \"gate 1\"\n },\n {\n \"address\": \"Hong Kong, Kai Tak, Airside, Kai Tak Station\",\n \"entrance\": \"gate 2\"\n }\n]",
            'pickup_entrance' => 'Gate 1',
            'entrance' => 'Gate 2',
            'intermediate_coordinates' => '[[22.325511148905,114.17194124311],[22.337365901628793,114.19650491327049]]',
            'area_id' => null,
            'sender_name' => null,
            'sender_phone' => null,
            'sender_address' => null,
            'receiver_name' => null,
            'receiver_phone' => null,
            'receiver_address' => null,
            'parcel_category_id' => null,
            'weight' => null,
            'payer' => null,
            'encoded_polyline' => '_eggCgp_xTLqJ?o@PaAIk@K[M[Ue@_AmA_A_BOe@Qs@B[EaAG{Ai@SeCHcA?O@w@v@g@`@y@hAW\\QUa@i@Y]]Yg@]iBo@SEmCMiACsCAaBB}@AqA@qAD}AJi@BcA@sBC[@q@L[LYP[^Mp@CNBBDDHLBPCPMRMFQ?]n@CNA^Bj@BLXz@h@z@d@b@rBlAn@l@\\l@Rj@Nl@@NBF@DBBNPVd@Nb@z@|C|@xCXt@P\\j@x@f@j@TPDAJ?JBPJb@MHS?AaAeA'
        ];

        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerRideCreate,
            $payloadInvalid
        );

        // Step 3: Assert - Check the response
        // Check if the response is successful and contains the expected data
        $response->assertStatus(403)->assertJson([
            'response_code' => "default_400",
            'message' => "Invalid or missing information",
            'errors' => [
                [
                    'error_code' => "type",
                    'message' => "The selected type is invalid.",
                ]
            ],
        ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 3.5 API Customer Create Ride Request - Unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_create_ride_request_unauthorized()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // init data for vehicle
        $vehicleAttr = new TestVehicleSeeder();
        $vehicleAttr->createVehicleAttribute();

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
        ]);

        // Step 2: prepare body request and call API
        $payload = [
            'pickup_coordinates' => '[22.324206,114.199237]',
            'destination_coordinates' => '[22.324206056622,114.19923707843]',
            'customer_coordinates' => '[22.324206,114.199237]',
            'customer_request_coordinates' => '[22.324206,114.199237]',
            'vehicle_category_id' => $vehicleAttr::$vehicleCategoryID,
            'estimated_distance' => '20.03',
            'estimated_time' => '40.47',
            'estimated_fare' => '30',
            'actual_fare' => '30',
            'note' => 'test 1',
            'payment_method' => 'cash',
            'type' => 'ride_request',
            'bid' => true,
            'pickup_address' => '85FX+MM Kai Tak, Hong Kong',
            'destination_address' => 'Hong Kong, Kai Tak, Airside, Kai Tak Station',
            'intermediate_addresses' => "[\n {\n \"address\": \"85FX+MM Kai Tak, Hong Kong\",\n \"entrance\": \"gate 1\"\n },\n {\n \"address\": \"Hong Kong, Kai Tak, Airside, Kai Tak Station\",\n \"entrance\": \"gate 2\"\n }\n]",
            'pickup_entrance' => 'Gate 1',
            'entrance' => 'Gate 2',
            'intermediate_coordinates' => '[[22.325511148905,114.17194124311],[22.337365901628793,114.19650491327049]]',
            'area_id' => null,
            'sender_name' => null,
            'sender_phone' => null,
            'sender_address' => null,
            'receiver_name' => null,
            'receiver_phone' => null,
            'receiver_address' => null,
            'parcel_category_id' => null,
            'weight' => null,
            'payer' => null,
            'encoded_polyline' => '_eggCgp_xTLqJ?o@PaAIk@K[M[Ue@_AmA_A_BOe@Qs@B[EaAG{Ai@SeCHcA?O@w@v@g@`@y@hAW\\QUa@i@Y]]Yg@]iBo@SEmCMiACsCAaBB}@AqA@qAD}AJi@BcA@sBC[@q@L[LYP[^Mp@CNBBDDHLBPCPMRMFQ?]n@CNA^Bj@BLXz@h@z@d@b@rBlAn@l@\\l@Rj@Nl@@NBF@DBBNPVd@Nb@z@|C|@xCXt@P\\j@x@f@j@TPDAJ?JBPJb@MHS?AaAeA'
        ];

        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerRideCreate,
            $payload
        );

        // Step 3: Assert - Check the response
        // Check the database for the new trip request
        $response->assertStatus(401);
        $this->assertDatabaseMissing('trip_requests', [
            'customer_id' => $customerInfo->id,
            'zone_id' => $this->variables->zoneID,
            'type' => 'ride_request',
            'current_status' => 'pending',
            'estimated_fare' => 30,
            'actual_fare' => 30,
        ]);
    }
}
