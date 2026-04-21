<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Database\Factories\UserFactory;

class ZoneStoreTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test admin can create zone with valid data
     *
     * @return void
     */
    public function test_admin_can_create_zone_with_valid_data()
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneData = $this->getValidZoneData();

        // Act: Submit zone creation form
        $response = $this->post(route('admin.zone.store'), $zoneData);

        // Assert: Zone created successfully
        $response->assertStatus(302);
        $response->assertRedirect();

        $this->assertDatabaseHas('zones', [
            'name' => $zoneData['name'],
            'is_active' => true,
        ]);
    }
}
