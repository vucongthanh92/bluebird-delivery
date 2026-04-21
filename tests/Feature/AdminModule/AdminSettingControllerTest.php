<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Illuminate\Http\UploadedFile;
use Modules\UserManagement\Entities\Role;
use Modules\UserManagement\Entities\User;
use Database\Seeders\AdminUserSeeder;

class AdminSettingControllerTest extends TestCase
{
    protected $role;
    protected $adminLogin;

    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }


    // View Profile Settings
    public function test_admin_get_profile_settings(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminProfileSettings);
        $response->assertStatus(200)->assertViewIs("adminmodule::profile-settings");
    }

    // Update Profile Settings
    public function test_admin_post_update_profile(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);
        $user = User::where('email', $adminLoginReq->email)->first();

        $updateProfileParams = [
            'first_name' => "notail",
            "last_name" => "super nova",
        ];

        $response = $this->post(
            $this->appConfig->restUrl
            . $this->appConfig->adminUpdateProfile
            . $user->id, $updateProfileParams);
        $response->assertStatus(302);
    }
}
