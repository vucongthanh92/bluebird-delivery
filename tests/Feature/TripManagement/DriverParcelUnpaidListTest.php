<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;
use Database\Seeders\TestCreateParcelInformationSeeder;

class DriverParcelUnpaidListTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API DriverParcelUnpaidListTest
     * ==========================================================
     * 1.1 API Test Driver Parcel Unpaid List success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_parcel_unpaid_list_success()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // authenticate driver
        $driverInfo = $driverObj->getDriverInfo(['driver_id' => $driverObj::$driverID]);
        $this->actingAs($driverInfo, 'api');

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

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'completed',
            'type' => 'parcel',
            'payment_status' => 'unpaid',
        ]);

        // init data for driver
        $parcelObj = new TestCreateParcelInformationSeeder();
        $parcelObj->initParcelInformation([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'payer' => 'sender',
            'weight' => 15,
        ]);

        // call API to apply coupon
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverParcelUnpaidList . '?limit=20&offset=1');

        // verify response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'ref_id',
                        'customer',
                        'driver',
                    ],
                ],
            ]);

        $responseData = $response->json('data');
        $this->assertCount(1, $responseData);
    }



    /** test API Trip Management
     * ==========================================================
     * API DriverParcelUnpaidListTest
     * ==========================================================
     * 1.2 API Test Driver Parcel Unpaid List unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_parcel_unpaid_list_unauthorized()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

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

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'completed',
            'type' => 'parcel',
            'payment_status' => 'unpaid',
        ]);

        // init data for driver
        $parcelObj = new TestCreateParcelInformationSeeder();
        $parcelObj->initParcelInformation([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'payer' => 'sender',
            'weight' => 15,
        ]);

        // call API to apply coupon
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverParcelUnpaidList . '?limit=20&offset=1');

        // verify response
        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ])
            ->assertJsonStructure([
                'message',
            ]);
    }
}
