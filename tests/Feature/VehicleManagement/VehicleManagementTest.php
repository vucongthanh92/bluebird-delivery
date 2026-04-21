<?php

namespace Tests\Feature\VehicleManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;

class VehicleManagementTest extends TestCase
{
    /** test Admin Vehicle
    * =========================================
    * ADMIN VEHICLE
    * =========================================
    * 01. Admin Vehicle get index
    * /admin/vehicle
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_get_index(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminVehiclePageIndex);
        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.vehicle.index');
    }



    /** test Admin Vehicle
    * =========================================
    * ADMIN VEHICLE
    * =========================================
    * 02. Admin Vehicle Get Create Page
    * /admin/vehicle/create
    * @param Request $request
    * @return token string
    * =========================================
    */
    public function test_admin_vehicle_get_create(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminVehiclePageCreate);
        $response->assertStatus(200)->assertViewIs('vehiclemanagement::admin.vehicle.create');
    }
}
