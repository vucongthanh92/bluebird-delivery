<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Illuminate\Support\Facades\DB;

class TripInfomationTest extends TestCase
{
    /** test API Trip Request Infomartion
     * =========================================
     * API DRIVER
     * =========================================
     * 01. API Driver Get Pending Ride List Success
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_driver_get_pending_ride_list_success()
    {
        // init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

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

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl .
            $this->appConfig->apiDriverGetPendingRideList .
            "?limit=100&offset=1");

        // verify assert response
        $response->assertStatus(200)->assertJson([
            'response_code' => 'default_200',
            'message' => "Successfully loaded",
        ]);
    }



    /** test API Trip Request Infomartion
     * =========================================
     * API DRIVER
     * =========================================
     * 02. API Customer Accept Bidding of Trip Request Success
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_driver_get_ride_detail_success()
    {
        // step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // step 2: init data driver level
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

        // step 3: create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // step 4: customer accept bidding
        $tripRequestSeeder->updateCustomerAcceptBidding([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'driver_id' => $driverSeeder::$driverID,
            'bid_fare' => 60,
        ]);

        // step 5: login with driver account
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // step 6: driver get trip request details
        $tripDetailRes = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl .
                str_replace("{trip_id}", (string) $tripRequestSeeder::$tripRequestId, $this->appConfig->apiDriverGetRideDetail)
        );

        // step 7: verify assert response
        $tripDetailRes->assertStatus(200)->assertJson([
            'response_code' => 'default_200',
            'message' => "Successfully loaded",
        ]);
    }
}
