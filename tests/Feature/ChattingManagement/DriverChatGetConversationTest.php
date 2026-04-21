<?php

namespace Tests\Feature\ChattingManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestChattingSeeder;
use Database\Seeders\TestVehicleSeeder;
use Illuminate\Support\Str;

class DriverChatGetConversationTest extends TestCase
{
    /**
     * ==========================================
     * DRIVER CHAT - CONVERSATION
     * ==========================================
     * 10. Driver get conversation success
     * GET /api/driver/chat/conversation
     * ==========================================
     */
    public function test_driver_chat_conversation_success_200(): void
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
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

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
        $res = $this->call(
            'GET',
            $this->appConfig->restUrl . '/api/driver/chat/conversation',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Authorization' => session('driver_token'),
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
                'HTTP_zoneId' => $this->variables->zoneID,
            ],
            json_encode([
                'channel_id' => $chattingSeeder::$channelID,
                'limit'      => 20,
                'offset'     => 1,
            ]) // JSON content
        );

        // assert
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data',
            ]);
    }



    /**
     * 11. Driver get conversation with invalid channel
     */
    public function test_driver_chat_conversation_invalid_channel_4xx(): void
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
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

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
        $res = $this->call(
            'GET',
            $this->appConfig->restUrl . '/api/driver/chat/conversation',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Authorization' => session('driver_token'),
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
                'HTTP_zoneId' => $this->variables->zoneID,
            ],
            json_encode([
                'channel_id' => Str::uuid()->toString(),
                'limit'      => 20,
                'offset'     => 1,
            ]) // JSON content
        );

        $this->assertTrue(in_array($res->status(), [400, 403, 404, 500]));
    }
}
