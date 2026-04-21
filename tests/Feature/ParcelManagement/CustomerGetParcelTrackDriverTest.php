<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;
use Database\Seeders\TestCreateParcelInformationSeeder;

class CustomerGetParcelTrackDriverTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerGetParcelTrackDriverTest
     * ==========================================================
     * 1.1 API Test successful tracking of parcel driver location
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_parcel_track_driver_success()
    {
        // init data for customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // acting as customer
        $this->actingAs($customerInfo, 'api');

        // init data for driver
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverLastLocation([
            'latitude' => "22.324206",
            'longitude' => "114.199237",
            'zone_id' => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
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

        // create parcel category and parcel weight
        $parcelObj->initParcelWeight();

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'type' => 'parcel',
        ]);

        // init data for parcel information
        $parcelObj->initParcelInformation([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'payer' => 'sender',
            'weight' => 15,
        ]);
        $parcelObj->initParcelFareParcelWeight([
            'zone_id'     => $this->variables->zoneID,
            'base_fare'   => 15,
            'fare_per_km' => 0,
        ]);

        // call API for customer get trip parcel detail
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerParcelTrackDriver
                . '?trip_request_id=' . $tripRequestSeeder::$tripRequestId
        );

        // assert response status and structure
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    'id',
                    'ref_id',
                    'driver',
                    'estimated_fare',
                    'discount_actual_fare',
                    'estimated_distance',
                    'paid_fare',
                    'actual_distance',
                ],
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerGetTripParcelDetailTest
     * ==========================================================
     * 1.2 API Test unauthorized tracking of customer ride location
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_trip_parcel_detail_unauthorized()
    {
        // init data for customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // init data for driver
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData(['testcase_key' => '']);
        $driverSeeder->initDriverLastLocation([
            'latitude' => "22.324206",
            'longitude' => "114.199237",
            'zone_id' => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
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

        // create parcel category and parcel weight
        $parcelObj->initParcelWeight();

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'driver_id' => $driverSeeder::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'type' => 'parcel',
        ]);

        // init data for parcel information
        $parcelObj->initParcelInformation([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'payer' => 'sender',
            'weight' => 15,
        ]);
        $parcelObj->initParcelFareParcelWeight([
            'zone_id'     => $this->variables->zoneID,
            'base_fare'   => 15,
            'fare_per_km' => 0,
        ]);

        // call API for customer get trip parcel detail
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerParcelTrackDriver
                . '?trip_request_id=' . $tripRequestSeeder::$tripRequestId
        );

        // assert response status and structure
        $response->assertStatus(401)
            ->assertJson([
                'message' => "Unauthenticated.",
            ]);
    }
}
