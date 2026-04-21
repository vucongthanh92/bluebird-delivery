<?php

namespace Tests\Feature\AuthManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class BroadcastingAuthTest extends TestCase
{

    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.1 API Test successful private-account-approved pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_account_approved_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-account-approved" . "." . $customerInfo->id
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.2 API Test successful private-ride-accepted pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_ride_accepted_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-ride-accepted" . "." . $tripRequestSeeder::$tripRequestId . "." . $driverSeeder::$driverID
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.3 API Test successful private-customer-trip-request pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_customer_trip_request_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-customer-trip-request" . "." . $driverSeeder::$driverID
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.4 API Test successful private-bid-rejected pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_bid_rejected_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-bid-rejected" . "." . $tripRequestSeeder::$tripRequestId . "." . $driverSeeder::$driverID
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.5 API Test successful private-withdraw-rejected pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_withdraw_rejected_pusher_channel_success()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo([
            'driver_id' => $driverSeeder::$driverID
        ]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-withdraw-rejected" . "." . $driverSeeder::$driverID
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.6 API Test successful private-customer-trip-cancelled pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_customer_trip_cancelled_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo([
            'driver_id' => $driverSeeder::$driverID
        ]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        $tripRequestSeeder->initTempTripNotifications([
            "driver_id" => $driverSeeder::$driverID,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-customer-trip-cancelled" . "." . $tripRequestSeeder::$tripRequestId . "." . $driverSeeder::$driverID
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.7 API Test successful private-another-driver-trip-accepted pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_another_driver_trip_accepted_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo([
            'driver_id' => $driverSeeder::$driverID
        ]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        $tripRequestSeeder->initTempTripNotifications([
            "driver_id" => $driverSeeder::$driverID,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-another-driver-trip-accepted" . "." . $tripRequestSeeder::$tripRequestId . "." . $driverSeeder::$driverID
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.8 API Test successful private-customer-coupon-applied pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_customer_coupon_applied_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo([
            'driver_id' => $driverSeeder::$driverID
        ]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-customer-coupon-applied" . "." . $tripRequestSeeder::$tripRequestId
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.9 API Test successful private-customer-coupon-applied pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_customer_coupon_removed_pusher_channel_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-customer-coupon-removed" . "." . $tripRequestSeeder::$tripRequestId
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('driver_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }



    /** test API Auth Management
     * =========================================================================
     * API BroadcastingAuthTest
     * =========================================================================
     * 1.10 API Test successful private-trip-waited-message pusher channel
     * @param Request $request
     * @return token string
     * =========================================================================
     */
    public function test_private_trip_waited_message_pusher_channel_success()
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

        // Step 2: Authenticate driver
        // $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        // $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // Step 3: Prepare payload
        $payload = [
            'socket_id'    => "37119.35058071",
            'channel_name' => "private-trip-waited-message" . "." . $tripRequestSeeder::$tripRequestId
        ];

        $httpApiUrl = $this->appConfig->restUrl . $this->appConfig->apiBroadcastAuth;
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->postJson($httpApiUrl, $payload);

        $response->assertStatus(200)
            ->assertJsonStructure([
                "auth"
            ]);
    }
}
