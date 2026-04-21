<?php
namespace Tests\Feature\ZoneManagement\Admin;
use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateZoneSeeder;

class ZoneExportTest extends TestCase
{
    use ZoneTestHelper;

    /**
     * Test admin can export zones as Excel
     *
     * @return void
     */
    public function test_admin_can_export_zones_as_excel()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $zoneSeeder = new TestCreateZoneSeeder();
        $zoneSeeder->CreateNewZone();

        // Act: Export as Excel
        $response = $this->get(route('admin.zone.export', ['file' => 'excel']));

        // Assert: Excel file downloaded
        $response->assertStatus(200);
    }
}
