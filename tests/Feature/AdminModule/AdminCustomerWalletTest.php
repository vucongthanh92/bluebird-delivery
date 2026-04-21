<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Modules\UserManagement\Entities\UserAccount;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\TestCreateCustomerAccountSeeder;

class AdminCustomerWalletTest extends TestCase
{
    protected $role;
    protected $adminLogin;

    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }


    public function test_admin_can_view_wallet_transactions()
    {
        $this->get(route('admin.customer.wallet.index'))
             ->assertStatus(200);
    }


    public function test_admin_can_add_fund_to_customer_wallet()
    {
        // Require a customer user and account
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        UserAccount::create(['user_id' => $customerInfo->id, 'wallet_balance' => 0]);

        // Act as admin
        $data = [
            'customer_id' => $customerInfo->id,
            'amount' => 100,
            'reference' => 'Test Fund'
        ];

        // Perform the wallet fund addition
        $this->post(route('admin.customer.wallet.store'), $data)
             ->assertRedirect();


        $this->assertDatabaseHas('user_accounts', [
            'user_id' => $customerInfo->id,
            'wallet_balance' => 100
        ]);
    }
}
