<?php

namespace Tests\Feature\UserManagement;

use Database\Seeders\TestCreateCustomerAccountSeeder;
use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateNotificationSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

class UserHandleNotificationTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER NOTIFICATION - LIST
     * ==========================================
     * 01. Customer get notification list success
     * GET /api/customer/notification-list
     * ==========================================
     */
    public function test_customer_get_notification_list_success_200(): void
    {
        // init data customer level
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

        // Step 2: create notification data for customer
        $notificationSeeder = new TestCreateNotificationSeeder();
        $notificationSeeder->initAppNotification([
            'user_id'         => $customerInfo->id,
            'ride_request_id' => $tripRequestSeeder::$tripRequestId,
            'title'           => 'Test Notification Title',
            'description'     => 'Test Notification Description',
            'type'            => 'ride_request',
            'action'          => 'ride_accepted',
        ]);

        // Step 3: prepare data for request to call customer notification list API
        $res = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl
                . '/api/customer/notification-list'
                . '?offset=1&limit=10'
        );

        // Step 4: assert response
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }


    /**
     * ==========================================
     * DRIVER NOTIFICATION - LIST
     * ==========================================
     * 02. Driver get notification list success
     * GET /api/driver/notification-list
     * ==========================================
     */
    public function test_driver_get_notification_list_success_200(): void
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 3: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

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

        // Step 2: create notification data for driver
        $notificationSeeder = new TestCreateNotificationSeeder();
        $notificationSeeder->initAppNotification([
            'user_id'         => $driverInfo->id,
            'ride_request_id' => $tripRequestSeeder::$tripRequestId,
            'title'           => 'Test Notification Title',
            'description'     => 'Test Notification Description',
            'type'            => 'ride_request',
            'action'          => 'ride_accepted',
        ]);

        // call API
        $res = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl
                . '/api/driver/notification-list'
                . '?offset=1&limit=10'
        );

        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }
}
