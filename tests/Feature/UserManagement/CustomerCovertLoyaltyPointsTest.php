<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateLoyaltyPointSeeder;

class CustomerCovertLoyaltyPointsTest extends TestCase
{

    /** test API Customer Management
     * ==========================================================
     * API CustomerConvertLoyaltyPointTest
     * ==========================================================
     * 1.1 API Test customer convert loyalty point success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_convert_loyalty_point_success()
    {

        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo(['loyalty_points' => 100]);
        $customerSeeder->initCustomerUserAccount([
            'user_id' => $customerInfo->id,
            'payable_balance' => 71.94,
            'receivable_balance' => 385.65,
            'received_balance' => 7062.79,
            'pending_balance' => 0,
            'wallet_balance' => 0,
        ]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $loyaltyPoint = new TestCreateLoyaltyPointSeeder();
        $loyaltyPoint->initLoyaltyPointsHistories([
            'user_id' => $customerInfo->id,
            'model'  => 'user_level',
            'points' => 100,
            'type'   => 'credit',
        ]);

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerLoyaltyPointsConvert,
                [
                    'points' => 50,
                ]
        );

        // Assert: Check for success response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
            ]);
    }



    /** test API Customer Management
     * ==========================================================
     * API CustomerGetLoyaltyPointListTest
     * ==========================================================
     * 1.2 API Test customer get loyalty point list unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_convert_loyalty_point_list_unauthorized()
    {

        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo(['loyalty_points' => 100]);
        $customerSeeder->initCustomerUserAccount([
            'user_id' => $customerInfo->id,
            'payable_balance' => 71.94,
            'receivable_balance' => 385.65,
            'received_balance' => 7062.79,
            'pending_balance' => 0,
            'wallet_balance' => 0,
        ]);

        // init data driver level
        $loyaltyPoint = new TestCreateLoyaltyPointSeeder();
        $loyaltyPoint->initLoyaltyPointsHistories([
            'user_id' => $customerInfo->id,
            'model'  => 'user_level',
            'points' => 100,
            'type'   => 'credit',
        ]);

        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerLoyaltyPointsConvert,
            [
                'points' => 50,
            ]
        );

        // Assert: Should be unauthorized
        $response->assertStatus(401)->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
