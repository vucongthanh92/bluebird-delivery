<?php

namespace Tests\Feature\BusinessManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestPromotionSeeder;

use function Laravel\Prompts\clear;

class AdminCouponSetupTest extends TestCase
{
    /**
     * ==========================================
     * ADMIN COUPON SETUP - INDEX
     * ==========================================
     * 01. Admin get coupon setup index
     * GET /admin/promotion/coupon-setup
     * ==========================================
     */
    public function test_admin_get_coupon_setup_index_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/coupon-setup'
        );
        $response->assertStatus(200);
    }


    /**
     * 02. Admin get create coupon page
     */
    public function test_admin_get_create_coupon_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/coupon-setup/create'
        );
        $response->assertStatus(200);
    }


    /**
     * 03. Admin store coupon
     */
    public function test_admin_store_coupon_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'coupon_code'      => 'TEST123',
            'coupon_type'      => 'default',
            'discount_type'    => 'percentage',
            'discount_amount'  => 10,
            'min_purchase'     => 50,
            'max_discount'     => 100,
            'limit'            => 100,
            'start_date'       => now()->format('Y-m-d'),
            'end_date'         => now()->addDays(30)->format('Y-m-d'),
            'is_active'        => 1,
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/promotion/coupon-setup/store',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


     /**
     * 04. Admin get edit coupon
     */
    public function test_admin_get_edit_coupon_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForCouponSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'zone_coupon_type' => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type' => 'all',
            'category_coupon_type' => '["all"]',
            'min_trip_amount' => 100,
            'max_coupon_amount' => 1000,
            'coupon' => 10,
            'amount_type' => 'percentage',
            'coupon_type' => 'default',
            'coupon_code' => 'SUMMER2024',
            'limit' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ]);

        // Act
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/coupon-setup/edit/' . TestPromotionSeeder::$couponSetupID
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * 05. Admin update coupon
     */
    public function test_admin_update_coupon_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForCouponSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'zone_coupon_type' => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type' => 'all',
            'category_coupon_type' => '["all"]',
            'min_trip_amount' => 100,
            'max_coupon_amount' => 1000,
            'coupon' => 10,
            'amount_type' => 'percentage',
            'coupon_type' => 'default',
            'coupon_code' => 'SUMMER2024',
            'limit' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ]);

        // Arrange
        $bodyRequest = [
            'coupon_code' => 'NEW123',
        ];

        // Act
        $response = $this->put(
            $this->appConfig->restUrl . '/admin/promotion/coupon-setup/update/' . TestPromotionSeeder::$couponSetupID,
            $bodyRequest
        );

        // Assert
        $response->assertStatus(302);
    }


    /**
     * 06. Admin delete coupon
     */
    public function test_admin_delete_coupon_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $promotionSeeder = new TestPromotionSeeder();
        $promotionSeeder->initDataForCouponSetup([
            'name' => 'Summer Sale',
            'description' => 'Get ready for summer with our exclusive discounts!',
            'zone_coupon_type' => 'custom',
            'customer_level_coupon_type' => 'custom',
            'customer_coupon_type' => 'all',
            'category_coupon_type' => '["all"]',
            'min_trip_amount' => 100,
            'max_coupon_amount' => 1000,
            'coupon' => 10,
            'amount_type' => 'percentage',
            'coupon_type' => 'default',
            'coupon_code' => 'SUMMER2024',
            'limit' => 9999,
            'start_date' => now(),
            'end_date' => now()->addDays(30),
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ]);

        $response = $this->delete(
            $this->appConfig->restUrl . '/admin/promotion/coupon-setup/delete/' . TestPromotionSeeder::$couponSetupID
        );

        $response->assertStatus(302);
    }
}
