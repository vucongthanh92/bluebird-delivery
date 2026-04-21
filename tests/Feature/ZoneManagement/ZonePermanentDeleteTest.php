<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Modules\ZoneManagement\Entities\Zone;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;

class ZonePermanentDeleteTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test admin can permanently delete zone
     *
     * @return void
     */
    public function test_admin_can_permanently_delete_zone()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneSeeder = new TestCreateZoneSeeder();
        $zoneObj = $zoneSeeder->CreateNewZone([
            'deleted_at' => now(),
        ]);

        // Act: Permanently delete zone
        $response = $this->delete(route('admin.zone.permanent-delete', $zoneObj->zoneID));

        // Assert: Zone permanently deleted
        $response->assertStatus(302);

        $this->assertDatabaseMissing('zones', ['id' => $zoneObj->zoneID]);
        $this->assertNull(Zone::withTrashed()->find($zoneObj->zoneID));
    }

    /**
     * Test zone permanent delete with invalid id
     *
     * @return void
     */
    public function test_zone_permanent_delete_with_invalid_id()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act: Try to delete non-existent zone
        $response = $this->delete(route('admin.zone.permanent-delete', 'invalid-id'));

        // Assert: Error response
        $response->assertStatus(500);
    }
}
