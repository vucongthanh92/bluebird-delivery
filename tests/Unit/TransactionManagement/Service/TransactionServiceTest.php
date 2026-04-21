<?php

namespace Tests\Unit\TransactionManagement\Services;

use Tests\TestCase;
use Mockery;
use Modules\TransactionManagement\Service\TransactionService;
use Modules\TransactionManagement\Repository\TransactionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class TransactionServiceTest extends TestCase
{
    protected $transactionService;
    protected $transactionRepository;

    public function setUp(): void
    {
        // Pure unit test - only setup mocks, no Laravel application needed
        $this->transactionRepository = Mockery::mock(TransactionRepositoryInterface::class);
        $this->transactionService = new TransactionService($this->transactionRepository);
    }

    /**
     * ==========================================
     * TRANSACTION SERVICE - CUSTOMER WALLET
     * ==========================================
     * 01. Test customerWalletTransaction returns all time data
     * ==========================================
     */
    public function test_customer_wallet_transaction_returns_all_time_data(): void
    {
        // Arrange
        $data = [
            'data' => 'all_time',
            'search' => '',
            'user_id' => 'all',
            'limit' => 1,
            'offset' => 1
        ];
        $expectedCriteria = [
            'account' => 'wallet_balance',
            'attribute' => 'fund_by_admin'
        ];
        $expectedSearchCriteria = [
            'fields' => ['id'],
            'value' => ''
        ];
        $mockResult = new EloquentCollection([
            [
                'id' => '123',
                'credit' => 100.00,
                'debit' => 0,
                'offset' => 0,
                'limit' => 1,
            ]
        ]);

        // Mock repository method
        // getBy signature: (criteria, searchCriteria, whereInCriteria, whereBetweenCriteria,
        //                   whereHasRelations, withAvgRelations, relations, orderBy,
        //                   limit, offset, onlyTrashed, withTrashed, withCountQuery, appends)
        $this->transactionRepository
            ->shouldReceive('getBy')
            ->once()
            ->with(
                $expectedCriteria,           // criteria
                $expectedSearchCriteria,     // searchCriteria
                [],                          // whereInCriteria
                [],                          // whereBetweenCriteria (empty for all_time)
                [],                          // whereHasRelations
                [],                          // withAvgRelations
                ['user'],                    // relations
                [],                          // orderBy
                null,                        // limit (passed as separate param)
                null,                        // offset (passed as separate param)
                false,                       // onlyTrashed
                false,                       // withTrashed
                [],                          // withCountQuery
                $data                        // appends
            )
            ->andReturn($mockResult);

        // Act
        $result = $this->transactionService->customerWalletTransaction($data);

        // Assert
        $this->assertTrue(
            $result instanceof EloquentCollection || $result instanceof LengthAwarePaginator
        );
        $this->assertCount(1, $result);
    }
}
