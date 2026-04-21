<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Illuminate\Http\UploadedFile;
use Modules\UserManagement\Entities\Role;
use Modules\UserManagement\Entities\User;
use Database\Seeders\AdminUserSeeder;

class AdminUserManagementTest extends TestCase
{
    protected $role;
    protected $adminLogin;

    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);

        // Create a role for testing
        $this->role = Role::create([
            'name' => 'Test Role',
            'modules' => ["dashboard", "zone_management", "trip_management", "parcel_management", "promotion_management", "vehicle_management", "fare_management", "user_management", "transaction_management", "business_management"],
            'is_active' => 1
        ]);
    }

    public function test_admin_can_view_driver_list()
    {
        $response = $this->get($this->appConfig->restUrl . '/admin/driver');
        $response->assertStatus(200)->assertViewIs("usermanagement::admin.driver.index");
    }


    public function test_admin_can_view_employee_list()
    {
        $this->get(route('admin.employee.index'))
            ->assertStatus(200)
            ->assertViewIs('usermanagement::admin.employee.index');
    }


    public function test_admin_can_store_new_employee()
    {
        $employeeData = [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '+85212345678',
            'password' => 'password123',
            'confirm_password' => 'password123',
            'identification_type' => 'driving_license',
            'identification_number' => 'AB123456',
            'role_id' => $this->role->id,
            'address' => '123 Test Street',
            'permission' => [
                "dashboard" => ["view"]
            ],
            'profile_image' => UploadedFile::fake()->image('avatar.jpg'),
        ];

        $this->post(route('admin.employee.store'), $employeeData)
            ->assertRedirect(route('admin.employee.index'));

        $this->assertDatabaseHas('users', ['email' => 'john.doe@example.com']);
    }

    // New test for updating an employee
    public function test_admin_can_update_employee()
    {
        $userAdmin = User::get()->first();

        $updateData = [
            'id' => $userAdmin->id,
            'first_name' => 'Test Updated',
        ];

        $this->put(route('admin.employee.update', $userAdmin->id), $updateData)
             ->assertRedirect();
    }

    public function test_admin_can_delete_employee()
    {
        // First, create an admin employee to delete
        $adminSeeder = new AdminUserSeeder();
        $employee = $adminSeeder->initAdminEmployee([
            'email' => 'test.employee@example.com'
        ]);

        // Perform the delete action
        $response = $this->delete(route('admin.employee.delete', $employee->id));

        // Assert the response status and redirection
        $response->assertStatus(302);
    }
}
