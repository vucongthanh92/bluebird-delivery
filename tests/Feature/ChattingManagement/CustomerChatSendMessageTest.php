<?php

namespace Tests\Feature\ChattingManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestChattingSeeder;
use Database\Seeders\TestVehicleSeeder;

class CustomerChatSendMessageTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER CHAT - SEND MESSAGE
     * ==========================================
     * 08. Customer send message success
     * PUT /api/customer/chat/send-message
     * ==========================================
     */
    public function test_customer_chat_send_message_success_200(): void
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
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

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'current_status' => ONGOING,
            'type' => 'ride_request',
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create channel + morph channelable = trip
        $chattingSeeder = new TestChattingSeeder();
        $chattingSeeder->initDataForChatting([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'customer_id' => $customerInfo->id,
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->putJson($this->appConfig->restUrl . '/api/customer/chat/send-message', [
            'channel_id' => $chattingSeeder::$channelID,
            'trip_id'    => $tripRequestSeeder::$tripRequestId,
            'message'    => 'hello driver',
        ]);

        $res->assertStatus(200);
        $this->assertDatabaseHas('channel_conversations', [
            'channel_id' => $chattingSeeder::$channelID,
            'user_id'    => $customerInfo->id,
            'message'    => 'hello driver',
        ]);
    }


    /**
     * 09. Customer send message when no trip ongoing/accepted
     */
    public function test_customer_chat_send_message_trip_not_found_500(): void
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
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

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'current_status' => ONGOING,
            'type' => 'ride_request',
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create channel + morph channelable = trip
        $chattingSeeder = new TestChattingSeeder();
        $chattingSeeder->initDataForChatting([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'customer_id' => $customerInfo->id,
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->putJson($this->appConfig->restUrl . '/api/customer/chat/send-message', [
            'channel_id' => $chattingSeeder::$channelID,
            'trip_id'    => 'invalid-trip-id',
            'message'    => 'hello driver',
        ]);

        $res->assertStatus(500);
    }
}
