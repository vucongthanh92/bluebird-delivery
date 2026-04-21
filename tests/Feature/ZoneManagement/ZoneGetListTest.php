<?php

namespace Tests\Feature\ZoneManagement\Admin;

use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;

class ZoneGetListTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test admin can get zones as JSON
     *
     * @return void
     */
    public function test_admin_can_get_zones_as_json()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneSeeder = new TestCreateZoneSeeder();
        $zoneSeeder->CreateNewZone();
        $zoneSeeder->CreateNewZone();

        // Act: Get zones as JSON
        $response = $this->get(route('admin.zone.get-zones'));

        // Assert: Returns JSON with zones
        $response->assertStatus(200);
    }
}
