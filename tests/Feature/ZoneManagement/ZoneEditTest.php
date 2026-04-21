<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Factories\UserFactory;

class ZoneEditTest extends TestCase
{
    use RefreshDatabase, ZoneTestHelper;

    /**
     * Test admin can view zone edit form
     *
     * @return void
     */
    public function test_admin_can_view_zone_edit_form()
    {
        // Arrange: Create admin and zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act: Request edit form
        $response = $this->get(route('admin.zone.edit', $this->variables->zoneID));
        // Assert: Edit form displayed
        $response->assertStatus(200);
        $response->assertViewIs('zonemanagement::admin.zone.edit');
    }

    /**
     * Test zone edit with invalid zone id
     *
     * @return void
     */
    public function test_zone_edit_with_invalid_zone_id()
    {
        // Arrange: Admin with permission
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act: Try to edit non-existent zone
        $response = $this->get(route('admin.zone.edit', 'invalid-uuid'));

        // Assert: Error response
        $response->assertStatus(302);
    }
}
