<?php

namespace Tests\Feature\ParcelManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateParcelInformationSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Tests\Helpers\MockupHelper;
use Tests\Helpers\RedisTestHelper;

class CustomerCreateTripParcelTest extends TestCase
{
    use MockupHelper;

    /**
     * Test API ParcelManagement
     * ==========================================================
     * API Customer Parcel Create
     * ==========================================================
     * 1.1 API Test Customer Create Parcel Request Success
     * @return void
     * ==========================================================
     */
    public function test_api_customer_create_parcel_request_success()
    {
        dump(config('database.redis.default'));

        // Step 1: Set specific Redis key for parcel service feature flag
        // Option 1: Use default Redis config from .env.testing
        $featureFlag = 'SPLITIO.split.parcel_service';
        $featureFlagValue = '{"changeNumber":1766345703320,"trafficTypeName":"user","name":"parcel_service","trafficAllocation":100,"trafficAllocationSeed":-2135708282,"seed":937341459,"status":"ACTIVE","killed":false,"defaultTreatment":"on","algo":2,"conditions":[{"conditionType":"ROLLOUT","matcherGroup":{"combiner":"AND","matchers":[{"keySelector":{"trafficType":"user","attribute":null},"matcherType":"ALL_KEYS","negate":false,"userDefinedSegmentMatcherData":null,"whitelistMatcherData":null,"unaryNumericMatcherData":null,"betweenMatcherData":null,"betweenStringMatcherData":null,"dependencyMatcherData":null,"booleanMatcherData":null,"stringMatcherData":null,"userDefinedLargeSegmentMatcherData":null}]},"partitions":[{"treatment":"on","size":100},{"treatment":"off","size":0}],"label":"default rule"}],"configurations":{},"sets":[],"impressionsDisabled":false,"prerequisites":null}';

        $redis = new RedisTestHelper();
        $redis->connect();
        if (!$redis->isConnected()) {
            $this->markTestSkipped('Redis is not available');
        }

        $redis->setKey($featureFlag, $featureFlagValue, 1800);

        // Mock external services (file upload, APIs, etc.)
        $this->mockExternalServices();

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

        // init data for parcel information
        $parcelObj = new TestCreateParcelInformationSeeder();
        $parcelObj->initParcelFare([
            'zone_id'     => $this->variables->zoneID,
            'base_fare'   => 15,
            'base_fare_per_km' => 0,
        ]);
        $parcelObj->initParcelCategory();
        $parcelObj->initParcelWeight();
        $parcelObj->initParcelFareParcelWeight([
            'zone_id'     => $this->variables->zoneID,
            'base_fare'   => 15,
            'fare_per_km' => 0,
        ]);

        // Prepare valid parcel creation data
        $payload = [
            'pickup_coordinates' => '[22.324206,114.199237]',
            'destination_coordinates' => '[22.324206056622,114.19923707843]',
            'customer_coordinates' => '[22.324206,114.199237]',
            'customer_request_coordinates' => '[22.324206,114.199237]',
            'vehicle_category_id' => null,
            'estimated_distance' => '20.03',
            'estimated_time' => '40.47',
            'estimated_fare' => '30',
            'actual_fare' => '30',
            'note' => 'test 1',
            'payment_method' => 'cash',
            'type' => 'parcel',
            'bid' => false,
            'pickup_address' => '85FX+MM Kai Tak, Hong Kong',
            'destination_address' => 'Hong Kong, Kai Tak, Airside, Kai Tak Station',
            'intermediate_addresses' => "[\n {\n \"address\": \"85FX+MM Kai Tak, Hong Kong\",\n \"entrance\": \"gate 1\"\n },\n {\n \"address\": \"Hong Kong, Kai Tak, Airside, Kai Tak Station\",\n \"entrance\": \"gate 2\"\n }\n]",
            'pickup_entrance' => 'Gate 1',
            'entrance' => 'Gate 2',
            'intermediate_coordinates' => '[[22.325511148905,114.17194124311],[22.337365901628793,114.19650491327049]]',
            'area_id' => null,
            'sender_name' => "John Doe",
            'sender_phone' => "+1234567890",
            'sender_address' => "123 Pickup Street, District 1",
            'receiver_name' => "Jane Smith",
            'receiver_phone' => "+0987654321",
            'receiver_address' => "456 Delivery Avenue, District 2",
            'parcel_category_id' => $parcelObj::$parcelCategoryID,
            "weight" => 4,
            "parcel_weight" => 4,
            'payer' => "sender",
            'encoded_polyline' => '_eggCgp_xTLqJ?o@PaAIk@K[M[Ue@_AmA_A_BOe@Qs@B[EaAG{Ai@SeCHcA?O@w@v@g@`@y@hAW\\QUa@i@Y]]Yg@]iBo@SEmCMiACsCAaBB}@AqA@qAD}AJi@BcA@sBC[@q@L[LYP[^Mp@CNBBDDHLBPCPMRMFQ?]n@CNA^Bj@BLXz@h@z@d@b@rBlAn@l@\\l@Rj@Nl@@NBF@DBBNPVd@Nb@z@|C|@xCXt@P\\j@x@f@j@TPDAJ?JBPJb@MHS?AaAeA'
        ];

        // Act: Create parcel request
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'Content-Type'   => 'application/json',
            'X-Localization' => 'en',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerParcelCreate,
            $payload
        );

        // Assert: Verify creation success
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    'id',
                    'ref_id',
                    'estimated_fare',
                    'actual_fare',
                    'discount_actual_fare',
                    'estimated_distance',
                    'paid_fare',
                    'actual_distance',
                ],
            ]);
    }



    /**
     * Test API ParcelManagement
     * ==========================================================
     * API Customer Parcel Create
     * ==========================================================
     * 1.2 API Test Customer Create Parcel Request Unauthorized
     * @return void
     * ==========================================================
     */
    public function test_api_customer_create_parcel_request_unauthorized()
    {
        // init data for parcel information
        $parcelObj = new TestCreateParcelInformationSeeder();
        $parcelObj->initParcelFare([
            'zone_id'     => $this->variables->zoneID,
            'base_fare'   => 15,
            'base_fare_per_km' => 0,
        ]);
        $parcelObj->initParcelCategory();
        $parcelObj->initParcelWeight();
        $parcelObj->initParcelFareParcelWeight([
            'zone_id'     => $this->variables->zoneID,
            'base_fare'   => 15,
            'fare_per_km' => 0,
        ]);

        // Prepare valid parcel creation data
        $payload = [
            'pickup_coordinates' => '[22.324206,114.199237]',
            'destination_coordinates' => '[22.324206056622,114.19923707843]',
            'customer_coordinates' => '[22.324206,114.199237]',
            'customer_request_coordinates' => '[22.324206,114.199237]',
            'vehicle_category_id' => null,
            'estimated_distance' => '20.03',
            'estimated_time' => '40.47',
            'estimated_fare' => '30',
            'actual_fare' => '30',
            'note' => 'test 1',
            'payment_method' => 'cash',
            'type' => 'parcel',
            'bid' => false,
            'pickup_address' => '85FX+MM Kai Tak, Hong Kong',
            'destination_address' => 'Hong Kong, Kai Tak, Airside, Kai Tak Station',
            'intermediate_addresses' => "[\n {\n \"address\": \"85FX+MM Kai Tak, Hong Kong\",\n \"entrance\": \"gate 1\"\n },\n {\n \"address\": \"Hong Kong, Kai Tak, Airside, Kai Tak Station\",\n \"entrance\": \"gate 2\"\n }\n]",
            'pickup_entrance' => 'Gate 1',
            'entrance' => 'Gate 2',
            'intermediate_coordinates' => '[[22.325511148905,114.17194124311],[22.337365901628793,114.19650491327049]]',
            'area_id' => null,
            'sender_name' => "John Doe",
            'sender_phone' => "+1234567890",
            'sender_address' => "123 Pickup Street, District 1",
            'receiver_name' => "Jane Smith",
            'receiver_phone' => "+0987654321",
            'receiver_address' => "456 Delivery Avenue, District 2",
            'parcel_category_id' => $parcelObj::$parcelCategoryID,
            "weight" => 4,
            "parcel_weight" => 4,
            'payer' => "sender",
            'encoded_polyline' => '_eggCgp_xTLqJ?o@PaAIk@K[M[Ue@_AmA_A_BOe@Qs@B[EaAG{Ai@SeCHcA?O@w@v@g@`@y@hAW\\QUa@i@Y]]Yg@]iBo@SEmCMiACsCAaBB}@AqA@qAD}AJi@BcA@sBC[@q@L[LYP[^Mp@CNBBDDHLBPCPMRMFQ?]n@CNA^Bj@BLXz@h@z@d@b@rBlAn@l@\\l@Rj@Nl@@NBF@DBBNPVd@Nb@z@|C|@xCXt@P\\j@x@f@j@TPDAJ?JBPJb@MHS?AaAeA'
        ];

        // Act: Call API without authentication
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerParcelCreate, $payload);

        // Assert: Should return unauthorized
        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
