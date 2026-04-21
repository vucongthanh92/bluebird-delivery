<?php

namespace Tests\Feature\VehicleManagement;

use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestVehicleSeeder;

class ApiDriverVehicleTest extends TestCase
{
    public function test_driver_get_vehicle_metadata_lists()
    {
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

        // Brands
        $this->getJson('/api/driver/vehicle/brand/list')->assertStatus(200);

        // Models
        $this->getJson('/api/driver/vehicle/model/list')->assertStatus(200);

        // Categories
        $this->getJson('/api/driver/vehicle/category/list')->assertStatus(200);
    }


    public function test_driver_register_vehicle()
    {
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
        $vehicleObj->createVehicleAttribute();

        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson('/api/driver/vehicle/store', [
            'driver_id' => $driverObj::$driverID,
            'upload_documents' => [
                UploadedFile::fake()->image('vehicle_document_1.jpg'),
                UploadedFile::fake()->image('vehicle_document_2.jpg'),
            ],
            'brand_id' => $vehicleObj::$vehicleBrandID,
            'model_id' => $vehicleObj::$vehicleModelID,
            'category_id' => $vehicleObj::$vehicleCategoryID,
            'licence_plate_number' => 'ABC-123',
            'licence_expire_date' => '2030-01-01',
            'vin_number' => 'VIN123456789',
            'transmission' => 'automatic',
            'fuel_type' => 'petrol',
            'ownership' => 'owned',
        ]);

        // Assert 200 OK or 403 if files missing (adjust based on strict validation)
        // If validation fails on files, assert 422/403 and message.
        // For strictly successful test, include Mock files:
        // 'profile_image' => UploadedFile::fake()->image('car.jpg')
        $response->assertStatus(200);
    }
}
