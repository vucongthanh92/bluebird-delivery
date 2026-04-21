<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Illuminate\Http\UploadedFile;
use Modules\UserManagement\Entities\Role;
use Modules\UserManagement\Entities\User;
use Database\Seeders\AdminUserSeeder;

class AdminWithdrawalMethodTest extends TestCase
{
    protected $role;
    protected $adminLogin;

    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }

    // View Withdraw Methods
    public function test_admin_can_view_withdraw_methods_index_200()
    {
        $this->get(route('admin.driver.withdraw-method.index'))
            ->assertStatus(200);
    }

    // Create Withdraw Method
    public function test_admin_can_view_create_withdraw_methods_200()
    {
        $this->get(route('admin.driver.withdraw-method.create'))
            ->assertStatus(200);
    }

    // Store Withdraw Method
    public function test_admin_can_store_withdraw_method()
    {
        $data = [
            'field_type' => ['string'],
            'field_name' => ['bank_name'],
            'method_name' => "Bank Transfer",
            'placeholder_text' => ['Bank Name'],
            'is_required' => ["1"],
            'is_active' => 1
        ];

        $response = $this->post($this->appConfig->restUrl . '/admin/driver/withdraw-method/store', $data);
        $response->assertStatus(302);

        $this->assertDatabaseHas('withdraw_methods', ['method_name' => 'Bank Transfer']);
    }

    // Edit Withdraw Method
    public function test_admin_can_view_edit_withdraw_methods()
    {
        $adminSeeder = new AdminUserSeeder();
        $method = $adminSeeder->initDataWithdrawMethod();

        $response = $this->get($this->appConfig->restUrl
            . '/admin/driver/withdraw-method/edit'
            . '/' . $method->id);
        $response->assertStatus(200);
    }


    // Edit Withdraw Method
    public function test_admin_can_update_default_status_200()
    {
        // Arrange
        $adminSeeder = new AdminUserSeeder();
        $method = $adminSeeder->initDataWithdrawMethod();

        // Act
        $response = $this->call(
            'GET',
            $this->appConfig->restUrl . '/admin/driver/withdraw-method/default-status-update',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
            ],
            json_encode([
                'id' => $method->id,
                'status' => 1,
            ])
        );

        // Assert
        $response->assertStatus(200);
    }


    // Edit Withdraw Method
    public function test_admin_can_update_active_status_200()
    {
        // Arrange
        $adminSeeder = new AdminUserSeeder();
        $method = $adminSeeder->initDataWithdrawMethod();

        // Act
        $response = $this->call(
            'GET',
            $this->appConfig->restUrl . '/admin/driver/withdraw-method/active-status-update',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
            ],
            json_encode([
                'id' => $method->id,
                'status' => 1,
            ])
        );

        // Assert
        $response->assertStatus(200);
    }


    // Store Withdraw Method
    public function test_admin_can_delete_withdraw_method()
    {
        // Arrange
        $adminSeeder = new AdminUserSeeder();
        $method = $adminSeeder->initDataWithdrawMethod();

        // Act
        $response = $this->delete($this->appConfig->restUrl . '/admin/driver/withdraw-method/delete/' . $method->id);

        // Assert
        $response->assertStatus(302);
    }
}
