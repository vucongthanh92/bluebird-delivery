<?php

namespace Tests\Feature\BusinessManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestPromotionSeeder;

use function Laravel\Prompts\clear;

class AdminDiscountSetupTest extends TestCase
{
    /**
     * ==========================================
     * ADMIN DISCOUNT SETUP - INDEX
     * ==========================================
     * 01. Admin get discount setup index
     * GET /admin/promotion/discount-setup
     * ==========================================
     */
    public function test_admin_get_discount_setup_index_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/discount-setup'
        );
        $response->assertStatus(200);
    }


    /**
     * 02. Admin get create discount page
     */
    public function test_admin_get_create_discount_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/discount-setup/create'
        );
        $response->assertStatus(200);
    }


    /**
     * 03. Admin store discount
     */
    public function test_admin_store_discount_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare request body
        $bodyRequest = [
            'title'          => 'Summer Discount',
            'discount_type'  => 'percentage',
            'discount_amount' => 20,
            'min_purchase'   => 100,
            'max_discount'   => 500,
            'start_date'     => now()->format('Y-m-d'),
            'end_date'       => now()->addDays(30)->format('Y-m-d'),
            'is_active'      => 1,
        ];

        // Send POST request to store discount
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/promotion/discount-setup/store',
            $bodyRequest
        );

        // Assert response status
        $response->assertStatus(302);
    }


    /**
     * 04. Admin get edit discount
     */
    public function test_admin_get_edit_discount_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Seed a discount setup to edit
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForDiscountSetup([
            'title' => 'Summer Sale',
            'short_description' => 'Get ready for summer with our exclusive discounts!',
            'terms_conditions' => 'test',
            'zone_discount_type' => 'custom',
            'customer_level_discount_type' => 'all',
            'customer_discount_type' => 'all',
            'module_discount_type' => '["all"]',
            'discount_amount_type' => 'amount',
            'max_discount_amount' => 1000,
            'discount_amount' => 10,
            'limit_per_user' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'is_active' => 1,
        ]);

        // Send GET request to edit discount
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/discount-setup/edit/' . $promotionSeeder::$discountSetupID
        );

        // Assert response status
        $response->assertStatus(200);
    }


    /**
     * 05. Admin update discount
     */
    public function test_admin_update_discount_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Seed a discount setup to edit
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForDiscountSetup([
            'title' => 'Summer Sale',
            'short_description' => 'Get ready for summer with our exclusive discounts!',
            'terms_conditions' => 'test',
            'zone_discount_type' => 'custom',
            'customer_level_discount_type' => 'all',
            'customer_discount_type' => 'all',
            'module_discount_type' => '["all"]',
            'discount_amount_type' => 'amount',
            'max_discount_amount' => 1000,
            'discount_amount' => 10,
            'limit_per_user' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'is_active' => 1,
        ]);

        // Fetch the inserted discount setup
        $bodyRequest = [
            'title' => 'Updated Title',
        ];

        // Send PUT request to update discount
        $response = $this->put(
            $this->appConfig->restUrl . '/admin/promotion/discount-setup/update/' . $promotionSeeder::$discountSetupID,
            $bodyRequest
        );

        // Assert response status
        $response->assertStatus(302);
    }


    /**
     * 06. Admin delete discount
     */
    public function test_admin_delete_discount_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Seed a discount setup to edit
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForDiscountSetup([
            'title' => 'Summer Sale',
            'short_description' => 'Get ready for summer with our exclusive discounts!',
            'terms_conditions' => 'test',
            'zone_discount_type' => 'custom',
            'customer_level_discount_type' => 'all',
            'customer_discount_type' => 'all',
            'module_discount_type' => '["all"]',
            'discount_amount_type' => 'amount',
            'max_discount_amount' => 1000,
            'discount_amount' => 10,
            'limit_per_user' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'is_active' => 1,
        ]);

        // Fetch the inserted discount setup
        $response = $this->delete(
            $this->appConfig->restUrl . '/admin/promotion/discount-setup/delete/' . $promotionSeeder::$discountSetupID
        );

        // Assert response status
        $response->assertStatus(302);
    }


    /**
     * 07. Admin update discount status
     */
    public function test_admin_update_discount_status_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Seed a discount setup to edit
        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForDiscountSetup([
            'title' => 'Summer Sale',
            'short_description' => 'Get ready for summer with our exclusive discounts!',
            'terms_conditions' => 'test',
            'zone_discount_type' => 'custom',
            'customer_level_discount_type' => 'all',
            'customer_discount_type' => 'all',
            'module_discount_type' => '["all"]',
            'discount_amount_type' => 'amount',
            'max_discount_amount' => 1000,
            'discount_amount' => 10,
            'limit_per_user' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'is_active' => 1,
        ]);

        // Fetch the inserted discount setup
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/discount-setup/status',
            ['id' => $promotionSeeder::$discountSetupID]
        );


        // Act
        $response = $this->call(
            'GET',
            $this->appConfig->restUrl . '/admin/promotion/discount-setup/status',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
                'HTTP_zoneId' => $this->variables->zoneID,
            ],
            json_encode([
                'id' => $promotionSeeder::$discountSetupID,
                'status' => 0,
            ])
        );

        $response->assertStatus(200);
    }
}
