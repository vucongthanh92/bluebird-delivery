<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Database\Factories\UserFactory;

class ZoneUpdateTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test admin can update zone with valid data
     *
     * @return void
     */
    public function test_admin_can_update_zone_with_valid_data()
    {
        // Arrange: Create admin and zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Create a zone to update
        $updateData = [
            '_token' => 'FlG4Knqrxef8nS0LGSTHT2Q369I9F7QK30V1DbQk',
            'name' => 'Updated Name',
            'coordinates' => $this->getValidPolygonCoordinates(),
            'is_active' => true,
        ];

        // Act: Update zone
        $response = $this->put(route('admin.zone.update', $this->variables->zoneID), $updateData);

        // Assert: Zone updated successfully
        $response->assertStatus(302);
        $this->assertDatabaseHas('zones', [
            'id' => $this->variables->zoneID,
            'name' => 'Updated Name',
        ]);
    }
}
