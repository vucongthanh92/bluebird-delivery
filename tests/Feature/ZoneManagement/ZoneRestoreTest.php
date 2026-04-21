<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;

class ZoneRestoreTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test super admin can restore soft deleted zone
     *
     * @return void
     */
    public function test_super_admin_can_restore_soft_deleted_zone()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneSeeder = new TestCreateZoneSeeder();
        $zoneObj = $zoneSeeder->CreateNewZone([
            'deleted_at' => now(),
        ]);

        // Act: Restore zone
        $response = $this->get(route('admin.zone.restore', $zoneObj->zoneID));

        // Assert: Zone restored
        $response->assertStatus(302);
        $response->assertRedirect(route('admin.zone.index'));

        $this->assertDatabaseHas('zones', [
            'id' => $zoneObj->zoneID,
            'deleted_at' => null,
        ]);
    }

    /**
     * Test zone restore with invalid id
     *
     * @return void
     */
    public function test_zone_restore_with_invalid_id()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act: Try to restore non-existent zone
        $response = $this->get(route('admin.zone.restore', 'invalid-id'));

        // Assert: Error response
        $response->assertStatus(500);
    }
}
