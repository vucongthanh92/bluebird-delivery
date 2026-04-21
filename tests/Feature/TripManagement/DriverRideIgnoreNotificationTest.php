<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class DriverRideIgnoreNotificationTest extends TestCase
{
    /** test API Bidding Management
     * =========================================================
     * DriverRideIgnoreNotificationTest
     * =========================================================
     * 1.1 API Driver Ignore Trip Notification Success
     * @param Request $request
     * @return token string
     * =========================================================
     */
    public function test_api_driver_ignore_notification_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Setp 2: init data driver level and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        $tripRequestSeeder->initTempTripNotifications([
            "driver_id" => $driverSeeder::$driverID,
        ]);

        // Step 4: test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverRideIgnoreNotification, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
        ]);

        // Step 5: verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message' => "Successfully loaded",
        ]);
    }
}
