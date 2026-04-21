<?php

namespace Tests\Feature\AdminModule;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Modules\UserManagement\Entities\UserAccount;
use Database\Seeders\TestCreateDriverAccountSeeder;

class AdminCashCollectTest extends TestCase
{
    protected $role;
    protected $adminLogin;

    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }

    // Test to verify admin can view cash collect page for drivers
    public function test_admin_can_collect_cash_from_driver()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();

        // Setup initial balance where driver owes money (payable > receivable)
        UserAccount::create([
            'user_id' => $driverSeeder::$driverID,
            'receivable_balance' => 100,
            'payable_balance' => 2000
        ]);

        $response = $this->post(
            route(
                'admin.driver.cash.collect',
                $driverSeeder::$driverID
            ),
            ['amount' => 200]
        )->assertRedirect();

        // verify assert response status
        $response->assertStatus(302);
    }


    // Test to verify admin can view cash collect page for drivers
    public function test_admin_view_collect_cash_from_driver()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();

        // Setup initial balance where driver owes money (payable > receivable)
        UserAccount::create([
            'user_id' => $driverSeeder::$driverID,
            'receivable_balance' => 100,
            'payable_balance' => 2000
        ]);

        // test driver bidding submit
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->getJson(
            $this->appConfig->restUrl
                . '/admin/driver/cash/'
                . $driverSeeder::$driverID
        );

        // verify assert response status
        $response->assertStatus(200)
            ->assertViewIs("usermanagement::admin.driver.withdraw.collect-cash");
    }
}
