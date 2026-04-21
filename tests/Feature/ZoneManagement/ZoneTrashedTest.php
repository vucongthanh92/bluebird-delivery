<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;

class ZoneTrashedTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test super admin can view trashed zones
     *
     * @return void
     */
    public function test_super_admin_can_view_trashed_zones()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneSeeder = new TestCreateZoneSeeder();
        $zoneObj = $zoneSeeder->CreateNewZone();

        // Act: View trashed zones
        $response = $this->get(route('admin.zone.trashed'));
        // Assert: Trashed zones displayed
        $response->assertStatus(200);
        $response->assertViewIs('zonemanagement::admin.zone.trashed');
    }
}
