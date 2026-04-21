<?php

namespace Tests\Feature\ZoneManagement\Admin;

use Tests\TestCase;
use Tests\Helpers\ZoneTestHelper;
use Modules\UserManagement\Entities\User;
use Database\Factories\UserFactory;

class ZoneIndexTest extends TestCase
{
    use ZoneTestHelper;
    /**
     * Test admin can view zone index page
     *
     * @return void
     */
    public function test_admin_can_view_zone_index_page()
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act: Request zone index page
        $response = $this->get(route('admin.zone.index'));

        // Assert: Page loads successfully
        $response->assertStatus(200);
        $response->assertViewIs('zonemanagement::admin.zone.index');
        $response->assertViewHas('zones');
    }



    /**
     * Test zone index displays paginated zones
     *
     * @return void
     */
    public function test_zone_index_displays_paginated_zones()
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act: Request first page
        $response = $this->get(route('admin.zone.index'));

        // Assert: Returns paginated results
        $response->assertStatus(200);
        $response->assertViewHas('zones', function ($zones) {
            return $zones instanceof \Illuminate\Pagination\LengthAwarePaginator;
        });
    }
}
