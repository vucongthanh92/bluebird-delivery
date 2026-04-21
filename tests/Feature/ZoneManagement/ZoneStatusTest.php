<?php

namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;

class ZoneStatusTest extends TestCase
{
    use RefreshDatabase, ZoneTestHelper;

    /**
     * Test admin can toggle zone status to inactive
     *
     * @return void
     */
    public function test_admin_can_toggle_zone_status_to_inactive()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneSeeder = new TestCreateZoneSeeder();
        $zoneObj = $zoneSeeder->CreateNewZone();

        // Act: Toggle status to inactive
        $response = $this->get(route('admin.zone.status')
            . '?id=' . urlencode($zoneObj->zoneID)
            . '&status=0');

        // Assert: Status changed to inactive
        $response->assertStatus(200);
        $response->assertJson(['is_active' => false]);
    }
}
