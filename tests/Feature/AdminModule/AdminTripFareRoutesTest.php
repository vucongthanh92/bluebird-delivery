<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestCreateParcelInformationSeeder;

class AdminTripFareRoutesTest extends TestCase
{
    protected $role;
    protected $adminLogin;

    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }

    // Trip Fare Index
    public function test_admin_view_trip_fare_index()
    {
        $response = $this->get($this->appConfig->restUrl . '/admin/fare/trip');
        $response->assertStatus(200)->assertViewIs('faremanagement::admin.trip.index');
    }

    // Create Trip Fare with invalid zone
    public function test_admin_trip_fare_create_invalid_zone()
    {
        $response = $this->get($this->appConfig->restUrl . '/admin/fare/trip/create/999999');
        $response->assertStatus(302);
    }

    // Create Trip Fare
    public function test_admin_trip_fare_create_success()
    {
        $zoneSeeder = new TestCreateZoneSeeder();
        $zone = $zoneSeeder->CreateNewZone([]);

        $vehicleSeeder = new TestVehicleSeeder();
        $vehicleSeeder->createVehicleCategory();

        $response = $this->get($this->appConfig->restUrl . '/admin/fare/trip/create/' . $zone->zoneID);
        $response->assertStatus(200)->assertViewIs('faremanagement::admin.trip.create');
    }

    // Store Trip Fare
    public function test_admin_trip_fare_store_success()
    {
        $zoneSeeder = new TestCreateZoneSeeder();
        $zone = $zoneSeeder->CreateNewZone([]);

        $newFare = $zoneSeeder->createdZoneWiseDefaultTripFare();

        $vehicleSeeder = new TestVehicleSeeder();
        $vehicleSeeder->createVehicleCategory();

        $payload = [
            'zone_id' => $zone->zoneID,
            'category_wise_different_fare' => 0,
            'base_fare' => 10,
            'base_fare_per_km' => 2,
            'waiting_fee' => 1,
            'vehicle_category_' . $vehicleSeeder::$vehicleCategoryID => 1,
            'default_fare_id' => $newFare->id,
        ];

        $response = $this->post($this->appConfig->restUrl . '/admin/fare/trip/store', $payload);
        $response->assertStatus(302);
    }

    // Parcel Fare Index
    public function test_admin_parcel_fare_index()
    {
        $response = $this->get($this->appConfig->restUrl . '/admin/fare/parcel');
        $response->assertStatus(200)->assertViewIs('faremanagement::admin.parcel.index');
    }

    // Create Parcel Fare with invalid zone
    public function test_admin_parcel_fare_create_invalid_zone()
    {
        $response = $this->get($this->appConfig->restUrl . '/admin/fare/parcel/create/999999');
        $response->assertStatus(302);
    }

    // Create Parcel Fare
    public function test_admin_parcel_fare_create_success()
    {
        $zoneSeeder = new TestCreateZoneSeeder();
        $zone = $zoneSeeder->CreateNewZone([]);

        $parcelSeeder = new TestCreateParcelInformationSeeder();
        $parcelSeeder->initParcelWeight();
        $parcelSeeder->initParcelCategory();

        $response = $this->get($this->appConfig->restUrl . '/admin/fare/parcel/create/' . $zone->zoneID);
        $response->assertStatus(200)->assertViewIs('faremanagement::admin.parcel.create');
    }

    // Store Parcel Fare
    public function test_admin_parcel_fare_store_success()
    {
        $zoneSeeder = new TestCreateZoneSeeder();
        $zone = $zoneSeeder->CreateNewZone([]);

        $parcelSeeder = new TestCreateParcelInformationSeeder();
        $parcelSeeder->initParcelWeight();
        $parcelSeeder->initParcelCategory();

        $payload = [
            'zone_id' => $zone->zoneID,
            'base_fare' => 10,
            'parcel_category' => [$parcelSeeder::$parcelCategoryID],
            'vehicleCategories' => [
                $parcelSeeder::$parcelWeightID
            ],
        ];

        $response = $this->post($this->appConfig->restUrl . '/admin/fare/parcel/store', $payload);
        $response->assertStatus(302);
    }
}
