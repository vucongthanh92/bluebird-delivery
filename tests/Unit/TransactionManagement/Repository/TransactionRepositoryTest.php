<?php

namespace Tests\Unit\TransactionManagement\Repository;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TransactionManagement\Repository\Eloquent\TransactionRepository;
use Modules\TransactionManagement\Entities\Transaction;

class TransactionRepositoryTest extends TestCase
{
    use RefreshDatabase;
    protected TransactionRepository $repository;
    public function setUp(): void
    {
        parent::setUp();
        $this->repository = app(TransactionRepository::class);
    }

    /**
     * ==========================================
     * TRANSACTION REPOSITORY - CREATE
     * ==========================================
     * 01. Test repository can create transaction
     * ==========================================
     */
    public function test_repository_can_create_transaction(): void
    {
        // Arrange
        $data = [
            'attribute' => 'driver_earning',
            'debit' => 0.00,
            'credit' => 100.50,
            'balance' => 100.50,
            'account' => 'received_balance',
            'trx_ref_id' => 'TXN-001',
        ];
        // Act
        $transaction = $this->repository->create($data);
        // Assert
        $this->assertInstanceOf(Transaction::class, $transaction);
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'attribute' => 'driver_earning',
            'credit' => 100.50,
        ]);
    }


    /**
     * 02. Test repository can find transaction by id
     */
    public function test_repository_can_find_transaction_by_id(): void
    {
        // Arrange
        $transaction = Transaction::factory()->create([
            'attribute' => 'driver_earning',
            'credit' => 50.00,
        ]);
        // Act
        $found = $this->repository->findOne($transaction->id);
        // Assert
        $this->assertNotNull($found);
        $this->assertEquals($transaction->id, $found->id);
        $this->assertEquals('driver_earning', $found->attribute);
    }


    /**
     * 03. Test repository can get by criteria
     */
    public function test_repository_can_get_by_criteria(): void
    {
        // Arrange
        Transaction::factory()->create(['account' => 'wallet_balance', 'credit' => 100]);
        Transaction::factory()->create(['account' => 'wallet_balance', 'credit' => 200]);
        Transaction::factory()->create(['account' => 'received_balance', 'credit' => 300]);
        // Act
        $result = $this->repository->getBy(['account' => 'wallet_balance']);
        // Assert
        $this->assertCount(2, $result);
        $this->assertEquals('wallet_balance', $result->first()->account);
    }


    /**
     * 04. Test repository can update transaction
     */
    public function test_repository_can_update_transaction(): void
    {
        // Arrange
        $transaction = Transaction::factory()->create([
            'balance' => 100.00,
        ]);
        // Act
        $this->repository->update($transaction->id, ['balance' => 150.00]);
        // Assert
        $transaction->refresh();
        $this->assertEquals(150.00, $transaction->balance);
    }


    /**
     * 05. Test repository can delete transaction
     */
    public function test_repository_can_delete_transaction(): void
    {
        // Arrange
        $transaction = Transaction::factory()->create();
        // Act
        $this->repository->delete($transaction->id);
        // Assert
        $this->assertDatabaseMissing('transactions', [
            'id' => $transaction->id,
        ]);
    }
}
