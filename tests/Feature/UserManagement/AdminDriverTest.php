<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Modules\UserManagement\Database\Factories\UserLevelFactory;
use Database\Factories\UserFactory;

class AdminDriverTest extends TestCase
{
    /** test admin driver management
    * =========================================
    * ADMIN DRIVER
    * =========================================
    * 01. Admin Driver Get Index Page
    * for flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_driver_get_index(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminDriverPageIndex);
        $response->assertStatus(200)->assertViewIs('usermanagement::admin.driver.index');
    }



    /** test admin driver management
    * =========================================
    * ADMIN DRIVER
    * =========================================
    * 02. Admin Driver Get Page Create
    * for flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_driver_get_create(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminDriverPageCreate);
        $response->assertStatus(200)->assertViewIs('usermanagement::admin.driver.create');
    }



    /** test admin driver management
    * =========================================
    * ADMIN DRIVER
    * =========================================
    * 03. Admin Store Driver
    * for flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_driver_post_store(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data Driver Level test: createDriverLevelReq
        $driverLevelReq = (new UserLevelFactory())->createDriverLevelReq()->make();
        $this->baseFlowAdminDriverCreateLevel($driverLevelReq);
    }
}
