<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Modules\ZoneManagement\Entities\Zone;
use Illuminate\Support\Facades\Cache;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;

class CustomerDriversNearMeTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.1 API Test successful retrieval of drivers near customer
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_can_get_drivers_near_me_success()
    {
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

        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint with valid coordinates
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Assert: Check for success response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    '*' => [
                        'user_id',
                        'type',
                        'latitude',
                        'longitude',
                        "zone_id",
                        'category'
                    ]
                ]
            ]);

        // Assert: Check that drivers are returned
        $responseData = $response->json('data');
        $this->assertCount(1, $responseData);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.2 API Test unauthorized access (no authentication)
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_unauthorized()
    {
        // Act: Call the endpoint without authentication
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Assert: Should be unauthorized
        $response->assertStatus(401);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.3 API Test unauthorized access (no authentication)
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_missing_zone_id()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint without zoneId header
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Assert: Should return zone not found error
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'zone_404',
                'message' => 'Zone not found'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.4 API Test with coordinates outside search radius
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_outside_search_radius()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint with coordinates far from drivers
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=25.000000&longitude=120.000000'
        );

        // Assert: Should return success but with empty content
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);

        // Assert: Should return empty array or no drivers
        $responseData = $response->json('data');
        $this->assertEmpty($responseData);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.5 API Test with invalid latitude/longitude parameters
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_invalid_coordinates()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint with invalid coordinates
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=invalid&longitude=invalid'
        );

        // Assert: Should handle invalid coordinates gracefully
        $response->assertStatus(200);

        // The response might be empty or contain an error, depending on implementation
        $responseData = $response->json();
        $this->assertArrayHasKey('data', $responseData);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.6 API Test with missing latitude/longitude parameters
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_missing_coordinates()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint without coordinates
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe);

        // Assert: Should handle missing coordinates gracefully
        $response->assertStatus(200);

        // The response might be empty or contain an error, depending on implementation
        $responseData = $response->json();
        $this->assertArrayHasKey('data', $responseData);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.7 API Test with offline drivers (should not be returned)
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_offline_drivers_excluded()
    {
        // Step 1: Arrange: Set one driver online and offline
        // init driver 1 offline
        $driver1 = new TestCreateDriverAccountSeeder();
        $driver1->initDriverData([
            'testcase_key' => 'status_offline',
        ]);
        $driver1->initDriverVehicle();
        $driver1->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init driver 2 online
        $driver2 = new TestCreateDriverAccountSeeder();
        $driver2->initDriverData([
            'testcase_key' => 'status_online',
        ]);
        $driver2->initDriverVehicle();
        $driver2->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // Step 2: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Step 3: Act: Call the endpoint
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Step 4: Assert: Should return only online drivers
        $response->assertStatus(200);

        $responseData = $response->json('data');
        $this->assertCount(1, $responseData); // Only 1 online drivers should be returned
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.8 API Test with offline drivers (should not be returned)
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_drivers_on_trip_excluded()
    {
        // Arrange: Set one driver to on_trip status
        $driver1 = new TestCreateDriverAccountSeeder();
        $driver1->initDriverData([
            'testcase_key' => 'update_ontrip_status',
        ]);

        $driver1->initDriverVehicle();
        $driver1->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init driver 2 online
        $driver2 = new TestCreateDriverAccountSeeder();
        $driver2->initDriverData([
            'testcase_key' => 'status_online',
        ]);
        $driver2->initDriverVehicle();
        $driver2->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // Authenticate customer
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Assert: Should return only available drivers
        $response->assertStatus(200);

        $responseData = $response->json('data');
        $this->assertCount(1, $responseData); // Only 1 available drivers should be returned
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.9 API Test with different search radius from cache
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_different_search_radius()
    {
        // Step 1: Arrange: Set different search radius
        Cache::put('search_radius', 10, 3600); // 10km radius

        // init driver 1 online
        $driver1 = new TestCreateDriverAccountSeeder();
        $driver1->initDriverData([
            'testcase_key' => 'status_online',
        ]);
        $driver1->initDriverVehicle();
        $driver1->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init driver 2 online
        $driver2 = new TestCreateDriverAccountSeeder();
        $driver2->initDriverData([
            'testcase_key' => 'status_online',
        ]);
        $driver2->initDriverVehicle();
        $driver2->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // Authenticate customer
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Assert: Should return drivers within 10km radius
        $response->assertStatus(200);

        $responseData = $response->json('data');
        $this->assertCount(2, $responseData); // All 2 drivers should be within 10km
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.10 API Test with no drivers in the zone
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_no_drivers_in_zone()
    {
        // Arrange: Create a new zone with no drivers
        $emptyZone = Zone::factory()->create([
            'name' => 'Empty Zone',
            'is_active' => 1
        ]);

        // Authenticate customer
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint with empty zone
        $response = $this->withHeaders([
            'zoneId' => $emptyZone->id,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Assert: Should return empty array
        $response->assertStatus(200);

        $responseData = $response->json('data');
        $this->assertEmpty($responseData);
    }



    /** test API Trip Management
     * ==========================================================
     * API CUSTOMER
     * ==========================================================
     * 1.11 API Test response structure and data integrity
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_drivers_near_me_response_structure()
    {
        // Arrange: Authenticate customer
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // Act: Call the endpoint
        $response = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerGetDriverNearMe
                . '?latitude=22.324206&longitude=114.199237'
        );

        // Assert: Check response structure
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'user_id',
                        'latitude',
                        'longitude',
                        'zone_id',
                        'type',
                        'created_at',
                        'updated_at'
                    ]
                ]
            ]);

        // Assert: Check data integrity
        $responseData = $response->json('data');
        if (!empty($responseData)) {
            $firstDriver = $responseData[0];

            // Check that latitude and longitude are numeric
            $this->assertIsNumeric($firstDriver['latitude']);
            $this->assertIsNumeric($firstDriver['longitude']);

            // Check that coordinates are within reasonable bounds
            $this->assertGreaterThanOrEqual(-90, $firstDriver['latitude']);
            $this->assertLessThanOrEqual(90, $firstDriver['latitude']);
            $this->assertGreaterThanOrEqual(-180, $firstDriver['longitude']);
            $this->assertLessThanOrEqual(180, $firstDriver['longitude']);

            // Check that zone_id matches
            $this->assertEquals($this->variables->zoneID, $firstDriver['zone_id']);

            // Check that type is driver
            $this->assertEquals('driver', $firstDriver['type']);
        }
    }
}
