<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;
use Database\Seeders\TestCreateParcelInformationSeeder;

class DriverUpdateTripParcelStatusTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API DriverUpdateTripParcelStatusTest
     * ==========================================================
     * 1.1 API Test Customer get trip parcel detail
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_updat_trip_parcel_status_success()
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

        // authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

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
            'Authorization'  => session('driver_token'),
        ])->putJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverParcelUpdateStatus,
            [
                'trip_request_id' => $tripRequestSeeder::$tripRequestId,
                'status' => 'completed',
            ]
        );

        // assert response status and structure
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_update_200",
                'message' => "Successfully updated",
            ]);
    }
}
