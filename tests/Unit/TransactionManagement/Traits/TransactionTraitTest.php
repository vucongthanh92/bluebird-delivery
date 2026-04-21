<?php

namespace Tests\Unit\TransactionManagement\Traits;

require_once __DIR__ . '/../../../Helpers/TransactionTraitFunctionsMock.php';
putenv('XDEBUG_MODE=off');
$_ENV['XDEBUG_MODE'] = 'off';

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Mockery;
use Modules\TransactionManagement\Traits\TransactionTrait;
use Tests\Unit\UnitTestCase;

/**
 * @runTestsInSeparateProcesses
 * @preserveGlobalState disabled
 */
class TransactionTraitTest extends UnitTestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        unset($GLOBALS['__transaction_trait_notifications']);
        parent::tearDown();
    }

    /**
     * @return Model&\Mockery\MockInterface
     */
    private function fakeModel(array $attributes = []): Model
    {
        /** @var Model&\Mockery\MockInterface $model */
        $model = Mockery::mock(Model::class)->makePartial();
        foreach ($attributes as $key => $value) {
            $model->{$key} = $value;
        }
        $model->shouldReceive('save')->andReturnTrue()->byDefault();
        return $model;
    }


    // Helper methods to mock facades and aliases
    private function mockDbFacade(): void
    {
        $db = Mockery::mock();
        $db->shouldReceive('beginTransaction')->andReturnNull()->byDefault();
        $db->shouldReceive('commit')->andReturnNull()->byDefault();
        $db->shouldReceive('rollback')->andReturnNull()->byDefault();
        $this->app->instance('db', $db);
        DB::swap($db);
    }


    // This method sets up the necessary mocks for User and UserAccount models based on the provided parameters
    private function mockAliases(
        array $whereAccounts = [],
        array $queryAccounts = [],
        string $adminId = 'admin-1',
        string $superAdminId = 'super-1'
    ): void {
        $this->mockDbFacade();

        $userAlias = Mockery::mock('alias:Modules\\UserManagement\\Entities\\User');
        $userWhere = Mockery::mock();
        $userAlias->shouldReceive('where')->andReturn($userWhere);
        $userWhere->shouldReceive('first')->andReturn((object)['id' => $adminId]);

        $userQuery = Mockery::mock();
        $userAlias->shouldReceive('query')->andReturn($userQuery);
        $userQuery->shouldReceive('where')->andReturnSelf();
        $userQuery->shouldReceive('first')->andReturn((object)['id' => $superAdminId]);

        $accountAlias = Mockery::mock('alias:Modules\\UserManagement\\Entities\\UserAccount');
        $accountWhere = Mockery::mock();
        $accountAlias->shouldReceive('where')->andReturn($accountWhere);
        $accountWhere->shouldReceive('first')->andReturnUsing(function () use (&$whereAccounts) {
            return array_shift($whereAccounts);
        });

        $accountQuery = Mockery::mock();
        $accountAlias->shouldReceive('query')->andReturn($accountQuery);
        $accountQuery->shouldReceive('firstWhere')->andReturnUsing(function () use (&$queryAccounts) {
            return array_shift($queryAccounts);
        });
        $accountQuery->shouldReceive('where')->andReturnSelf();
        $accountQuery->shouldReceive('first')->andReturnUsing(function () use (&$queryAccounts) {
            return array_shift($queryAccounts);
        });

        $transaction = Mockery::mock('overload:Modules\\TransactionManagement\\Entities\\Transaction');
        $transaction->shouldReceive('save')->andSet('id', 'trx-1')->andReturnTrue()->byDefault();
        $transaction->shouldReceive('__get')->with('id')->andReturn('trx-1')->byDefault();
        $transaction->shouldIgnoreMissing();
    }


    // This method creates an anonymous class that uses the TransactionTrait and provides a method to track driver level checks
    private function makeTraitHarness(): object
    {
        return new class {
            use TransactionTrait;
            public array $driverLevelChecked = [];

            public function driverLevelUpdateChecker($driver): void
            {
                $this->driverLevelChecked[] = $driver;
            }
        };
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 01. Test digitalPaymentTransaction method updates balances correctly with coupon and discount.
     * ==========================================
     */
    public function test_digital_payment_transaction_with_coupon_and_discount(): void
    {
        $admin = $this->fakeModel(['payable_balance' => 0, 'received_balance' => 0]);
        $rider = $this->fakeModel(['receivable_balance' => 0]);
        $adminCoupon = $this->fakeModel(['payable_balance' => 0]);
        $adminDiscount = $this->fakeModel(['payable_balance' => 0]);
        $riderCoupon = $this->fakeModel(['receivable_balance' => 0]);
        $riderDiscount = $this->fakeModel(['receivable_balance' => 0]);
        $this->mockAliases([$admin, $rider, $adminCoupon, $adminDiscount, $riderCoupon, $riderDiscount]);

        $trip = (object)[
            'id' => 't1',
            'paid_fare' => 100,
            'fee' => (object)['admin_commission' => 30],
            'driver' => (object)['id' => 'd1'],
            'coupon_id' => 'c1',
            'coupon_amount' => 5,
            'discount_amount' => 2,
        ];
        $harness = $this->makeTraitHarness();
        $harness->digitalPaymentTransaction($trip);

        $this->assertSame(70, $admin->payable_balance);
        $this->assertSame(30, $admin->received_balance);
        $this->assertCount(1, $harness->driverLevelChecked);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 02. Test cashTransaction method updates balances correctly with coupon and discount.
     * ==========================================
     */
    public function test_cash_transaction_with_coupon_and_discount(): void
    {
        $rider = $this->fakeModel(['payable_balance' => 0, 'received_balance' => 0]);
        $riderCoupon = $this->fakeModel(['receivable_balance' => 0]);
        $riderDiscount = $this->fakeModel(['receivable_balance' => 0]);
        $admin = $this->fakeModel(['receivable_balance' => 0]);
        $adminCoupon = $this->fakeModel(['payable_balance' => 0]);
        $adminDiscount = $this->fakeModel(['payable_balance' => 0]);
        $this->mockAliases([$rider, $riderCoupon, $riderDiscount, $admin, $adminCoupon, $adminDiscount]);

        $trip = (object)[
            'id' => 't1',
            'paid_fare' => 100,
            'fee' => (object)['admin_commission' => 30],
            'driver' => (object)['id' => 'd1'],
            'coupon_id' => 'c1',
            'coupon_amount' => 5,
            'discount_amount' => 2,
        ];
        $harness = $this->makeTraitHarness();
        $harness->cashTransaction($trip);

        $this->assertSame(30, $rider->payable_balance);
        $this->assertSame(70, $rider->received_balance);
        $this->assertSame(30, $admin->receivable_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 03. Test walletTransaction method updates balances correctly with coupon and discount.
     * ==========================================
     */
    public function test_wallet_transaction_with_coupon_and_discount(): void
    {
        $customer = $this->fakeModel(['wallet_balance' => 200]);
        $admin = $this->fakeModel(['payable_balance' => 0, 'received_balance' => 0]);
        $adminCoupon = $this->fakeModel(['payable_balance' => 0]);
        $adminDiscount = $this->fakeModel(['payable_balance' => 0]);
        $rider = $this->fakeModel(['receivable_balance' => 0]);
        $riderCoupon = $this->fakeModel(['receivable_balance' => 0]);
        $riderDiscount = $this->fakeModel(['receivable_balance' => 0]);
        $this->mockAliases([$customer, $admin, $adminCoupon, $adminDiscount, $rider, $riderCoupon, $riderDiscount]);

        $trip = (object)[
            'id' => 't1',
            'paid_fare' => 100,
            'fee' => (object)['admin_commission' => 30],
            'customer' => (object)['id' => 'c1'],
            'driver' => (object)['id' => 'd1'],
            'coupon_id' => 'c1',
            'coupon_amount' => 5,
            'discount_amount' => 2,
        ];
        $harness = $this->makeTraitHarness();
        $harness->walletTransaction($trip);

        $this->assertSame(100, $customer->wallet_balance);
        $this->assertSame(70, $admin->payable_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 04. Test customerLoyaltyPointsTransaction method updates wallet and returns model.
     * ==========================================
     */
    public function test_customer_loyalty_points_transaction_updates_wallet_and_returns_model(): void
    {
        $customer = $this->fakeModel(['wallet_balance' => 10]);
        $this->mockAliases([], [$customer]);
        $harness = $this->makeTraitHarness();

        $result = $harness->customerLoyaltyPointsTransaction((object)['id' => 'u1'], 5);

        $this->assertSame($customer, $result);
        $this->assertSame(15, $customer->wallet_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 05. Test driverLoyaltyPointsTransaction method updates receivable and returns model.
     * ==========================================
     */
    public function test_driver_loyalty_points_transaction_updates_receivable_and_returns_model(): void
    {
        $driver = $this->fakeModel(['receivable_balance' => 10]);
        $this->mockAliases([], [$driver]);
        $harness = $this->makeTraitHarness();

        $result = $harness->driverLoyaltyPointsTransaction((object)['id' => 'u1'], 5);

        $this->assertSame($driver, $result);
        $this->assertSame(15, $driver->receivable_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 06. Test withdrawRequestWithAdjustTransaction method updates driver and admin accounts correctly.
     * ==========================================
     */
    public function test_withdraw_request_with_adjust_transaction_updates_driver_and_admin_accounts(): void
    {
        $driver = $this->fakeModel(['payable_balance' => 20, 'receivable_balance' => 100, 'pending_balance' => 0]);
        $admin = $this->fakeModel(['received_balance' => 0, 'receivable_balance' => 50]);
        $this->mockAliases([$driver], [$admin]);
        $harness = $this->makeTraitHarness();

        $result = $harness->withdrawRequestWithAdjustTransaction((object)['id' => 'd1'], 30, (object)['id' => 'w1']);

        $this->assertSame($driver, $result);
        $this->assertSame(50, $driver->receivable_balance);
        $this->assertSame(0, $driver->payable_balance);
        $this->assertSame(30, $driver->pending_balance);
        $this->assertSame(20, $admin->received_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 07. Test withdrawRequestWithoutAdjustTransaction method updates driver account correctly.
     * ==========================================
     */
    public function test_withdraw_request_without_adjust_transaction_updates_driver_account(): void
    {
        $driver = $this->fakeModel(['receivable_balance' => 100, 'pending_balance' => 0]);
        $this->mockAliases([$driver], []);
        $harness = $this->makeTraitHarness();

        $result = $harness->withdrawRequestWithoutAdjustTransaction((object)['id' => 'd1'], 30, (object)['id' => 'w1']);

        $this->assertSame($driver, $result);
        $this->assertSame(70, $driver->receivable_balance);
        $this->assertSame(30, $driver->pending_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 08. Test withdrawRequestReverseTransaction method updates driver account correctly when denied.
     * ==========================================
     */
    public function test_withdraw_request_reverse_transaction_denied_branch(): void
    {
        $driver = $this->fakeModel(['receivable_balance' => 100, 'pending_balance' => 0, 'total_withdrawn' => 0]);
        $this->mockAliases([$driver], []);
        $harness = $this->makeTraitHarness();

        $result = $harness->withdrawRequestReverseTransaction((object)['id' => 'd1'], 30, (object)['id' => 'w1', 'status' => DENIED]);

        $this->assertSame($driver, $result);
        $this->assertSame(70, $driver->receivable_balance);
        $this->assertSame(30, $driver->pending_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 09. Test withdrawRequestReverseTransaction method updates driver and admin accounts correctly when settled.
     * ==========================================
     */
    public function test_withdraw_request_reverse_transaction_settled_branch(): void
    {
        $driver = $this->fakeModel(['receivable_balance' => 0, 'pending_balance' => 0, 'total_withdrawn' => 60]);
        $admin = $this->fakeModel(['payable_balance' => 0]);
        $this->mockAliases([$driver], [$admin], 'admin-1', 'super-1');
        $harness = $this->makeTraitHarness();

        $result = $harness->withdrawRequestReverseTransaction((object)['id' => 'd1'], 30, (object)['id' => 'w1', 'status' => SETTLED]);

        $this->assertSame($driver, $result);
        $this->assertSame(30, $driver->total_withdrawn);
        $this->assertSame(30, $driver->pending_balance);
        $this->assertSame(30, $admin->payable_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 10. Test withdrawRequestCancelTransaction method updates driver account correctly.
     * ==========================================
     */
    public function test_withdraw_request_cancel_transaction_updates_pending_and_receivable(): void
    {
        $driver = $this->fakeModel(['receivable_balance' => 0, 'pending_balance' => 50]);
        $this->mockAliases([$driver], []);
        $harness = $this->makeTraitHarness();

        $result = $harness->withdrawRequestCancelTransaction((object)['id' => 'd1'], 30, (object)['id' => 'w1']);

        $this->assertSame($driver, $result);
        $this->assertSame(30, $driver->receivable_balance);
        $this->assertSame(20, $driver->pending_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 11. Test withdrawRequestAcceptTransaction method updates driver and admin accounts correctly.
     * ==========================================
     */
    public function test_withdraw_request_accept_transaction_updates_driver_and_admin(): void
    {
        $driver = $this->fakeModel(['pending_balance' => 50, 'total_withdrawn' => 10]);
        $admin = $this->fakeModel(['payable_balance' => 80]);
        $this->mockAliases([$driver], [$admin], 'admin-1', 'super-1');
        $harness = $this->makeTraitHarness();

        $result = $harness->withdrawRequestAcceptTransaction((object)['id' => 'd1'], 30, (object)['id' => 'w1']);

        $this->assertSame($driver, $result);
        $this->assertSame(20, $driver->pending_balance);
        $this->assertSame(40, $driver->total_withdrawn);
        $this->assertSame(50, $admin->payable_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 12. Test customerLevelRewardTransaction method updates customer wallet correctly.
     * ==========================================
     */
    public function test_customer_level_reward_transaction_updates_wallet(): void
    {
        $customer = $this->fakeModel(['wallet_balance' => 10]);
        $this->mockAliases([], [$customer]);
        $harness = $this->makeTraitHarness();

        $harness->customerLevelRewardTransaction((object)['id' => 'u1'], 5);
        $this->assertSame(15, $customer->wallet_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 13. Test driverLevelRewardTransaction method updates driver receivable correctly.
     * ==========================================
     */
    public function test_driver_level_reward_transaction_updates_receivable(): void
    {
        $driver = $this->fakeModel(['receivable_balance' => 10]);
        $this->mockAliases([], [$driver]);
        $harness = $this->makeTraitHarness();

        $harness->driverLevelRewardTransaction((object)['id' => 'u1'], 5);
        $this->assertSame(15, $driver->receivable_balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 14. Test collectCashWithoutAdjustTransaction method updates balances and sends notification correctly.
     * ==========================================
     */
    public function test_collect_cash_without_adjust_transaction_updates_balances_and_sends_notification(): void
    {
        $driver = $this->fakeModel(['payable_balance' => 50, 'received_balance' => 0]);
        $admin = $this->fakeModel(['received_balance' => 10]);
        $this->mockAliases([], [$driver, $admin]);
        $harness = $this->makeTraitHarness();

        $harness->collectCashWithoutAdjustTransaction((object)['id' => 'd1', 'fcm_token' => null], 20);

        $this->assertSame(30, $driver->payable_balance);
        $this->assertSame(30, $admin->received_balance);
        $this->assertNotEmpty($GLOBALS['__transaction_trait_notifications'] ?? []);
    }


    /**
     * ==========================================
     * TRANSACTION MODULE - TRAIT TESTS
     * ==========================================
     * 15. Test collectCashWithAdjustTransaction method updates balances and sends notification correctly.
     * ==========================================
     */
    public function test_collect_cash_with_adjust_transaction_updates_balances_and_sends_notification(): void
    {
        $driver = $this->fakeModel(['payable_balance' => 100, 'receivable_balance' => 30, 'received_balance' => 5]);
        $admin = $this->fakeModel(['received_balance' => 10, 'receivable_balance' => 40, 'payable_balance' => 70]);
        $this->mockAliases([], [$driver, $admin]);
        $harness = $this->makeTraitHarness();

        $harness->collectCashWithAdjustTransaction((object)['id' => 'd1', 'fcm_token' => null], 20);

        $this->assertSame(50, $driver->payable_balance);
        $this->assertSame(0, $driver->receivable_balance);
        $this->assertSame(35, $driver->received_balance);
        $this->assertSame(60, $admin->received_balance);
        $this->assertSame(10, $admin->receivable_balance);
        $this->assertSame(40, $admin->payable_balance);
        $this->assertNotEmpty($GLOBALS['__transaction_trait_notifications'] ?? []);
    }
}
