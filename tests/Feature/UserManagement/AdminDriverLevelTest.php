<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Modules\UserManagement\Database\Factories\UserManagementFactory;
use Database\Factories\UserFactory;

class AdminDriverLevelTest extends TestCase
{
    /** test admin driver level management
    * =========================================
    * ADMIN DRIVER LEVEL
    * =========================================
    * 1. Admin Store Driver Level
    * for flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_driver_post_store_level(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data Driver Level test: createDriverLevelReq
        $driverReq = (new UserManagementFactory())->createDriverReq()->make();
        $this->baseFlowAdminDriverCreate($driverReq);
    }
}
