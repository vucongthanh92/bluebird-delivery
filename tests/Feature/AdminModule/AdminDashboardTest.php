<?php
namespace Tests\Feature\AdminModule;
use Tests\TestCase;
use Database\Factories\UserFactory;

class AdminDashboardTest extends TestCase
{
    public function test_admin_can_view_dashboard()
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Make the API call to get notification configuration
        $response = $this->get($this->appConfig->restUrl . '/admin');

        // Assert the response status and view
        $response->assertStatus(200)
            ->assertViewIs('adminmodule::dashboard');
    }
}
