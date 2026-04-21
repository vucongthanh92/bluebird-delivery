<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Illuminate\Http\UploadedFile;
use Modules\UserManagement\Entities\Role;
use Modules\UserManagement\Entities\User;
use Database\Seeders\AdminUserSeeder;

class AdminEmployeeRoleTest extends TestCase
{
    protected $role;
    protected $adminLogin;

    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }


    public function test_admin_can_view_role_list()
    {
        // First, create an admin employee to delete
        $adminSeeder = new AdminUserSeeder();
        $adminSeeder->initDataRole();

        // Then, test viewing the role list
        $this->get(route('admin.employee.role.index'))
            ->assertStatus(200);
    }


    public function test_admin_can_store_role()
    {
        $roleData = [
            'name' => 'New Role',
            'modules' => ['dashboard', 'user_management'],
            'status' => 1
        ];

        // Test storing a new role
        $this->post(route('admin.employee.role.store'), $roleData)
            ->assertRedirect();

        // Verify the role is stored in the database
        $this->assertDatabaseHas('roles', ['name' => 'New Role']);
    }


    public function test_admin_can_update_role()
    {
        // First, create an admin employee to delete
        $adminSeeder = new AdminUserSeeder();
        $newRole = $adminSeeder->initDataRole();

        // Get the created role
        $this->put(route('admin.employee.role.update', $newRole->id), [
            'name' => 'Updated Role',
            'modules' => ['dashboard']
        ])->assertRedirect(route('admin.employee.role.index'));

        // Verify the role is updated in the database
        $this->assertDatabaseHas('roles', ['name' => 'Updated Role']);
    }


    public function test_admin_can_delete_role()
    {
        // First, create an admin employee to delete
        $adminSeeder = new AdminUserSeeder();
        $newRole = $adminSeeder->initDataRole();

        // Test deleting the role
        $this->delete(route('admin.employee.role.delete', $newRole->id))
            ->assertRedirect();

        // Verify the role is deleted from the database
        $this->assertDatabaseMissing('roles', ['id' => $newRole->id]);
    }
}
