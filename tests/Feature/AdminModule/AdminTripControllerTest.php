<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Modules\TripManagement\Entities\TripRequest;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;

class AdminTripControllerTest extends TestCase
{
    public function test_admin_can_view_trip_list()
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $this->get('/admin/trip/list/all')->assertStatus(200);
    }


    public function test_admin_can_export_trips()
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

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
            'customer_id' => $customerInfo->id,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'ongoing',
            'type' => 'parcel',
        ]);

        // Get trip info
        $response = $this->get($this->appConfig->restUrl . '/admin/trip/export?type=all&user_type=customer');

        // Assert
        $response->assertStatus(200);
    }
}
