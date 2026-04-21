<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateLoyaltyPointSeeder;

class CustomerGetLoyaltyPointListTest extends TestCase
{

    /** test API Customer Management
     * ==========================================================
     * API CustomerGetLoyaltyPointListTest
     * ==========================================================
     * 1.1 API Test customer get loyalty point list success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_loyalty_point_list_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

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
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerLoyaltyPointsList
                . '?limit=20&offset=1'
        );

        // Assert: Check for success response
        $response->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    '*' => [
                        'user_id',
                        'model',
                        'model_id',
                        'points',
                        "type",
                    ]
                ]
            ]);

        // Assert: Check that drivers are returned
        $responseData = $response->json('data');
        $this->assertCount(1, $responseData);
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
    public function test_customer_get_loyalty_point_list_unauthorized()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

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
        ])->getJson(
            $this->appConfig->restUrl . $this->appConfig->apiCustomerLoyaltyPointsList
                . '?limit=20&offset=1'
        );

        // Assert: Should be unauthorized
        $response->assertStatus(401)->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
}
