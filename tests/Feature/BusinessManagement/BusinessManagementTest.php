<?php

namespace Tests\Feature\BusinessManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;

class BusinessManagementTest extends TestCase
{
    public function test_business_module_web_get_setup_info(): void
    {
       // login with admin user
       $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
       $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminBusinessSetupInfo);
        $response->assertStatus(200)->assertViewIs('businessmanagement::admin.business-setup.index');
    }

    public function test_business_module_web_get_setup_driver(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminBusinessSetupDriver);
        $response->assertStatus(200)->assertViewIs('businessmanagement::admin.business-setup.driver');
    }

    public function test_business_module_web_get_setup_customer(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminBusinessSetupCustomer);
        $response->assertStatus(200)->assertViewIs('businessmanagement::admin.business-setup.customer');
    }

    public function test_business_module_web_get_setup_tripfare_penalty(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminBusinessSetupTripFarePenalty);
        $response->assertStatus(200)->assertViewIs('businessmanagement::admin.business-setup.fare_and_penalty');
    }

    public function test_business_module_web_get_setup_tripfare_trips(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminBusinessSetupTripFareTrips);
        $response->assertStatus(200)->assertViewIs('businessmanagement::admin.business-setup.trips');
    }

    public function test_business_module_web_get_setup_info_setting(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminBusinessSetupInfoSetting);
        $response->assertStatus(200)->assertViewIs('businessmanagement::admin.business-setup.settings');
    }
}
