<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateLoyaltyPointSeeder;

class CustomerGetLevelListTest extends TestCase
{

    /** test API User Management
     * ==========================================================
     * API CustomerGetLevelListTest
     * ==========================================================
     * 1.1 API Test customer get level list success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_customer_get_level_list_success()
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerObj = new TestCreateCustomerAccountSeeder();

        // init data customer level
        $customerObj->createdCustomerLevel();

        $customerInfo = $customerObj->getCustomerInfo([
            'loyalty_points' => 1500,
            'user_level_id'  =>  $customerObj::$levelID,
        ]);
        $this->actingAs($customerInfo, 'api');

        // Step 2: Act - Make the API call
        $response = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerLevelList);

        // Assert: Check for success response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data' => [
                    'next_level',
                    'current_level',
                    'completed_current_level_target',
                    'level_completed',
                ],
            ]);
    }
}
