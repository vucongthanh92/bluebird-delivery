<?php

namespace Tests\Feature\TransactionManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTransactionSeeder;

class DriverGetListTransactionTest extends TestCase
{

    /** Test API Transaction Management
     * ==========================================================
     * API Name: Driver Get List Transaction
     * ==========================================================
     * 1.1 API Test Driver Get List Transaction Success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_driver_get_list_transaction_success()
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
            'attribute' => "driver_earning",
            'debit' => 0,
            'credit' => 345.61,
            'balance' => 345.61,
            'user_id' => $driverSeeder::$driverID,
            'account' => "received_balance",
        ]);

        // test driver get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverGetListTransaction);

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
    public function test_api_driver_get_list_transaction_unauthorized()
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
            'attribute' => "driver_earning",
            'debit' => 0,
            'credit' => 345.61,
            'balance' => 345.61,
            'user_id' => $driverSeeder::$driverID,
            'account' => "received_balance",
        ]);

        // test driver get list transaction
        $response = $this->withHeaders([
            'Authorization'  => session('driver_token'),
            'Accept' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverGetListTransaction);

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
    public function test_api_driver_get_list_transaction_no_record()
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
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverGetListTransaction);

        // assert response
        $response->assertStatus(200)
            ->assertJsonCount(0, 'data');
    }
}
