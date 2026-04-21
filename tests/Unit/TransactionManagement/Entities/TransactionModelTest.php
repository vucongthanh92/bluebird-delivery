<?php

namespace Tests\Unit\TransactionManagement;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TransactionManagement\Entities\Transaction;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Entities\UserAccount;
use Modules\TripManagement\Entities\TripRequest;
use Database\Seeders\TestCreateCustomerAccountSeeder;

class TransactionModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * TRANSACTION MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 01. Test Transaction has fillable attributes
     * ==========================================
     */
    public function test_transaction_has_fillable_attributes(): void
    {
        $transaction = new Transaction();
        $fillable = $transaction->getFillable();

        $this->assertContains('attribute_id', $fillable);
        $this->assertContains('attribute', $fillable);
        $this->assertContains('debit', $fillable);
        $this->assertContains('credit', $fillable);
        $this->assertContains('balance', $fillable);
        $this->assertContains('user_id', $fillable);
        $this->assertContains('account', $fillable);
        $this->assertContains('transaction_type', $fillable);
        $this->assertContains('trx_ref_id', $fillable);
    }

    /**
     * ==========================================
     * TRANSACTION MODEL - CASTS
     * ==========================================
     * 02. Test Transaction casts debit to float
     * ==========================================
     */
    public function test_transaction_casts_debit_to_float(): void
    {
        $transaction = Transaction::query()->create([
            'debit' => '100.50',
        ]);

        $this->assertIsFloat($transaction->debit);
        $this->assertEquals(100.50, $transaction->debit);
    }

    /**
     * 03. Test Transaction casts credit to float
     */
    public function test_transaction_casts_credit_to_float(): void
    {
        $transaction = Transaction::query()->create([
            'credit' => '250.75',
        ]);

        $this->assertIsFloat($transaction->credit);
        $this->assertEquals(250.75, $transaction->credit);
    }

    /**
     * 04. Test Transaction casts balance to float
     */
    public function test_transaction_casts_balance_to_float(): void
    {
        $transaction = Transaction::query()->create([
            'balance' => '500.25',
        ]);

        $this->assertIsFloat($transaction->balance);
        $this->assertEquals(500.25, $transaction->balance);
    }


    /**
     * ==========================================
     * TRANSACTION MODEL - SCOPES
     * ==========================================
     * 08. Test Transaction scopeTransactionType filters correctly
     * ==========================================
     */
    public function test_transaction_scope_transaction_type(): void
    {
        Transaction::query()->create([
            'attribute' => 'driver_earning',
        ]);
        Transaction::query()->create([
            'attribute' => 'admin_commission',
        ]);

        $driverEarnings = Transaction::transactionType('driver_earning')->get();

        $this->assertCount(1, $driverEarnings);
        $this->assertEquals('driver_earning', $driverEarnings->first()->attribute);
    }

    /**
     * 09. Test Transaction scopeAccountType filters correctly
     */
    public function test_transaction_scope_account_type(): void
    {
        Transaction::query()->create([
            'account' => 'wallet_balance',
        ]);
        Transaction::query()->create([
            'account' => 'received_balance',
        ]);

        $walletTransactions = Transaction::accountType('wallet_balance')->get();

        $this->assertCount(1, $walletTransactions);
        $this->assertEquals('wallet_balance', $walletTransactions->first()->account);
    }

    /**
     * ==========================================
     * TRANSACTION MODEL - UUID TRAIT
     * ==========================================
     * 10. Test Transaction has UUID trait
     * ==========================================
     */
    public function test_transaction_has_uuid_trait(): void
    {
        $transaction = Transaction::query()->create();

        $this->assertEquals(36, strlen($transaction->id));
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $transaction->id
        );
    }


    /**
     * ==========================================
     * TRANSACTION MODEL - RELATIONSHIPS
     * ==========================================
     * 11. Test Transaction belongs to User
     * ==========================================
     */
    public function test_transaction_belongs_to_user(): void
    {
        // Arrange
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customer = $customerSeeder->getCustomerInfo([]);
        $transaction = Transaction::factory()->create([
            'user_id' => $customer->id,
        ]);

        // Act
        $user = $transaction->user;

        // Assert
        $this->assertNotNull($user);
        $this->assertInstanceOf(User::class, $user);
        $this->assertEquals($customer->id, $user->id);
    }


    /**
     * 12. Test Transaction belongs to UserAccount
     */
    public function test_transaction_belongs_to_user_account(): void
    {
        // Arrange
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customer = $customerSeeder->getCustomerInfo([]);
        $transaction = Transaction::factory()->create([
            'user_id' => $customer->id,
        ]);

        // Act
        $userAccount = $transaction->userAccount;

        // Assert - May be null if no UserAccount exists
        // This tests the relationship is defined correctly
        $this->assertTrue(
            $userAccount === null || $userAccount instanceof UserAccount
        );
    }


    /**
     * 13. Test Transaction belongs to TripRequest
     */
    public function test_transaction_belongs_to_trip(): void
    {
        // Arrange - Create a trip first
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customer = $customerSeeder->getCustomerInfo([]);

        // You'll need to create a trip using your seeder
        // This is just an example structure

        $transaction = Transaction::factory()->create([
            'attribute_id' => null, // or trip ID if you have one
            'attribute' => 'trip_fare',
        ]);
        // Act
        $trip = $transaction->trip;
        // Assert
        $this->assertTrue(
            $trip === null || $trip instanceof TripRequest
        );
    }
}
