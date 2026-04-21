<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;
use Faker\Factory as Faker;
use Modules\UserManagement\Entities\Role;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Entities\ModuleAccess;
use Modules\UserManagement\Entities\WithdrawMethod;

class AdminUserSeeder extends Seeder
{

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('users')->insert([
            'id' => Uuid::uuid4(),
            'first_name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => bcrypt(12345678),
            'user_type' => 'super-admin',
            'is_active' => true
        ]);
    }

    // Initialize an admin employee user
    function initAdminEmployee($req)
    {
        $role = $this->initDataRole();

        $email = $req['email'] ?? $this->faker->unique()->safeEmail();

        User::query()->create([
            'id' => Uuid::uuid4(),
            'first_name' => $req['first_name'] ?? 'Test',
            'last_name' => $req['last_name'] ?? 'Employee',
            'email' => $email,
            'password' => bcrypt(12345678),
            'user_type' => 'admin-employee',
            'is_active' => true,
            'role_id' => $role->id
        ]);

        $newUser = User::query()->firstWhere('email', $email);

        $this->initDataModuleAccess([
            'user_id' => $newUser->id,
            'role_id' => $role->id,
        ]);

        return $newUser;
    }

    // Initialize role data
    function initDataRole()
    {
        Role::query()->create([
            'name' => 'Super Admin',
            'modules' => ["dashboard", "zone_management", "trip_management", "parcel_management", "promotion_management", "vehicle_management", "fare_management", "user_management", "transaction_management", "business_management"],
            'is_active' => 1
        ]);
        return Role::query()->firstWhere('name', 'Super Admin');
    }

    // Initialize module access data
    function initDataModuleAccess($req)
    {
        ModuleAccess::query()->create([
            'user_id' => $req['user_id'],
            'role_id' => $req['role_id'],
            'module_name' => 'dashboard',
            'view' => 1,
        ]);

        return ModuleAccess::query()->firstWhere('user_id', $req['user_id']);
    }


    function initDataWithdrawMethod()
    {
        WithdrawMethod::query()->create([
            'method_name' => "bank_name",
            'method_fields' => [
                [
                    'input_type' => 'string',
                    'input_name' => 'bank_name',
                    'placeholder' => 'Bank Name',
                    'is_required' => 1,
                ]
            ],
            'is_default' => 1,
            'is_active' => 1,
        ]);

        return WithdrawMethod::query()->firstWhere('method_name', "bank_name");
    }
}
