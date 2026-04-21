<?php

namespace Tests\Feature\TransactionManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateTransactionSeeder;

class CustomerGetListTransactionTest extends TestCase
{

    /** Test API Transaction Management
     * ==========================================================
     * API Name: Customer Get List Transaction
     * ==========================================================
     * 1.1 API Test Customer Get List Transaction Success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_list_transaction_success()
    {
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        // create transaction for driver
        $txnObj = new TestCreateTransactionSeeder();
        $txnObj->createTransactionWithParam([
            'attribute' => "driver_earning",
            'debit' => 0,
            'credit' => 345.61,
            'balance' => 345.61,
            'user_id' => $customerInfo->id,
            'account' => "received_balance",
        ]);

        // test customer get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerGetListTransaction);

        // assert response
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonStructure([
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'attribute',
                        'attribute_id',
                        'debit',
                        'credit',
                        'balance',
                        'wallet_balance',
                        'pending_balance',
                        'user_id',
                    ]
                ]
            ]);
    }



    /** Test API Transaction Management
     * ==========================================================
     * API Name: Driver Get List Transaction
     * ==========================================================
     * 1.2 API Test Driver Get List Transaction Unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_list_transaction_unauthorized()
    {
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // create transaction for customer
        $txnObj = new TestCreateTransactionSeeder();
        $txnObj->createTransactionWithParam([
            'attribute' => "driver_earning",
            'debit' => 0,
            'credit' => 345.61,
            'balance' => 345.61,
            'user_id' => $customerInfo->id,
            'account' => "received_balance",
        ]);

        // test customer get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerGetListTransaction);

        // Assert: Should be unauthorized
        $response->assertStatus(401);
    }


    /** Test API Transaction Management
     * ==========================================================
     * API Name: Driver Get List Transaction
     * ==========================================================
     * 1.3 API Test Driver Get List Transaction No Record
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_get_list_transaction_no_record()
    {
        // init data customer level
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);

        // login with customer user
        $this->actingAs($customerInfo, 'api');

        // test customer get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerGetListTransaction);

        // assert response
        $response->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }


    /**
     * ==========================================
     * CUSTOMER TRANSACTION API - FILTERING
     * ==========================================
     * 1.4 Test customer can filter transactions by type
     * ==========================================
     */
    public function test_customer_can_filter_transactions_by_type(): void
    {
        // Arrange
        $customerObj = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerObj->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // Create transactions with different account types
        $txnObj = new TestCreateTransactionSeeder();
        $txnObj->createTransactionWithParam([
            'user_id' => $customerInfo->id,
            'account' => 'wallet_balance',
            'credit' => 100.00,
        ]);
        $txnObj->createTransactionWithParam([
            'user_id' => $customerInfo->id,
            'account' => 'received_balance',
            'credit' => 200.00,
        ]);

        // Act - Filter by wallet_balance
        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'Accept' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl .
                $this->appConfig->apiCustomerGetListTransaction .
                '?type=wallet_balance'
        );

        // Assert
        $response->assertStatus(200);
    }
}
