<?php

namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Database\Factories\UserFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ZoneDestroyTest extends TestCase
{
    use RefreshDatabase, ZoneTestHelper;

    /**
     * Test admin can soft delete zone
     *
     * @return void
     */
    public function test_admin_can_soft_delete_zone()
    {
        // Arrange: Create admin and zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act: Delete zone
        $response = $this->delete(route('admin.zone.delete', $this->variables->zoneID));

        // Assert: Zone soft deleted
        $response->assertStatus(302);
        $this->assertSoftDeleted('zones', ['id' => $this->variables->zoneID]);
    }
}
