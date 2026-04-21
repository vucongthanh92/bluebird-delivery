<?php

namespace Tests\Feature\TransactionManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTransactionSeeder;

class DriverGetListTransactionWalletTest extends TestCase
{

    /** Test API Transaction Management
     * ==========================================================
     * API Name: Driver Get List Transaction Wallet
     * ==========================================================
     * 1.1 API Test Driver Get List Transaction Wallet Success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_transaction_wallet_success()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // create transaction for driver
        $txnObj = new TestCreateTransactionSeeder();
        $txnObj->createTransactionWithParam([
            'attribute' => "level_reward",
            'debit' => 0,
            'credit' => 100,
            'balance' => 8795.90,
            'user_id' => $driverSeeder::$driverID,
            'account' => "wallet_balance",
        ]);

        // test driver get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl
            . $this->appConfig->apiDriverGetListTransactionWallet
            . "?limit=100&offset=1"
        );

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
     * API Name: Driver Get List Transaction Wallet
     * ==========================================================
     * 1.2 API Test Driver Get List Transaction Wallet Unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_transaction_wallet_unauthorized()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);


        // create transaction for driver
        $txnObj = new TestCreateTransactionSeeder();
        $txnObj->createTransactionWithParam([
            'attribute' => "level_reward",
            'debit' => 0,
            'credit' => 100,
            'balance' => 8795.90,
            'user_id' => $driverSeeder::$driverID,
            'account' => "wallet_balance",
        ]);

        // test driver get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl
            . $this->appConfig->apiDriverGetListTransactionWallet
            . "?limit=100&offset=1"
        );

        // Assert: Should be unauthorized
        $response->assertStatus(401);
    }



    /** Test API Transaction Management
     * ==========================================================
     * API Name: Driver Get List Transaction Wallet
     * ==========================================================
     * 1.3 API Test Driver Get List Transaction Wallet No Record
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_transaction_wallet_no_record()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // test driver get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl
            . $this->appConfig->apiDriverGetListTransactionWallet
            . "?limit=100&offset=1"
        );

        // assert response
        $response->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }



    /** Test API Transaction Management
     * ==========================================================
     * API Name: Driver Get List Transaction Payable
     * ==========================================================
     * 1.4 API Test Driver Get List Transaction Payable Missing Param
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_transaction_payable_missing_param()
    {
        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // create transaction for driver
        $txnObj = new TestCreateTransactionSeeder();
        $txnObj->createTransactionWithParam([
            'attribute' => "level_reward",
            'debit' => 0,
            'credit' => 100,
            'balance' => 8795.90,
            'user_id' => $driverSeeder::$driverID,
            'account' => "wallet_balance",
        ]);

        // test driver get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl
            . $this->appConfig->apiDriverGetListTransactionWallet
        );

        // assert response
        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "default_400",
                'message' => "Invalid or missing information",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'errors'
            ])
            ->assertJsonFragment([
                'error_code' => 'limit',
                'message' => "The limit field is required.",
            ])
            ->assertJsonFragment([
                'error_code' => 'offset',
                'message' => "The offset field is required.",
            ]);
    }
}
