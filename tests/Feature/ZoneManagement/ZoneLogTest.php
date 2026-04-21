<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;

class ZoneLogTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test admin can view zone activity logs
     *
     * @return void
     */
    public function test_admin_can_view_zone_activity_logs()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneSeeder = new TestCreateZoneSeeder();
        $zoneSeeder->CreateNewZone();

        // Act: View logs
        $response = $this->get(route('admin.zone.log'));

        // Assert: Logs displayed
        $response->assertStatus(200);
    }
}
