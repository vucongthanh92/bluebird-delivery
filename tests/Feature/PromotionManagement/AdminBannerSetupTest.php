<?php

namespace Tests\Feature\BusinessManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestPromotionSeeder;

class AdminBannerSetupTest extends TestCase
{
    /**
     * ==========================================
     * ADMIN BANNER SETUP - INDEX
     * ==========================================
     * 01. Admin get banner setup index
     * GET /admin/promotion/banner-setup
     * ==========================================
     */
    public function test_admin_get_banner_setup_index_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup'
        );
        $response->assertStatus(200);
    }


    /**
     * 02. Admin store banner
     */
    public function test_admin_store_banner_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'name'        => 'Test Banner',
            'description' => 'Banner description',
            'image'       => null,
            'is_active'   => 1,
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/store',
            $bodyRequest
        );

        // Assert the response status
        $response->assertStatus(302);
    }


    /**
     * 03. Admin get edit banner
     */
    public function test_admin_get_edit_banner_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $promotionSeeder = new TestPromotionSeeder();
        $banner = $promotionSeeder->initDataForBannerSetups([
            'name'              => 'Test Banner',
            'description'       => 'Banner description',
            'image'             => null,
            'banner_group'      => 'all',
            'start_date'        => now(),
            'end_date'          => now()->addDays(30),
            'total_redirection' => 0,
            'is_active'         => 1,
        ]);

        // Prepare database with necessary banner setup
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/edit/' . $banner->id
        );

        // Assert the response status
        $response->assertStatus(200);
    }


    /**
     * 04. Admin update banner
     */
    public function test_admin_update_banner_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary banner setup
        $promotionSeeder = new TestPromotionSeeder();
        $banner = $promotionSeeder->initDataForBannerSetups([
            'name'              => 'Test Banner',
            'description'       => 'Banner description',
            'image'             => null,
            'banner_group'      => 'all',
            'start_date'        => now(),
            'end_date'          => now()->addDays(30),
            'total_redirection' => 0,
            'is_active'         => 1,
        ]);

        // Prepare database with necessary banner setup
        $bodyRequest = [
            'name' => 'Updated Title',
        ];

        // Make the PUT request to update banner setup
        $response = $this->put(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/update/' . $banner->id,
            $bodyRequest
        );

        // Assert the response status
        $response->assertStatus(302);
    }


    /**
     * 05. Admin delete banner
     */
    public function test_admin_delete_banner_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary banner setup
        $promotionSeeder = new TestPromotionSeeder();
        $banner = $promotionSeeder->initDataForBannerSetups([
            'name'              => 'Test Banner',
            'description'       => 'Banner description',
            'image'             => null,
            'banner_group'      => 'all',
            'start_date'        => now(),
            'end_date'          => now()->addDays(30),
            'total_redirection' => 0,
            'is_active'         => 1,
        ]);

        // Make the DELETE request to delete banner setup
        $response = $this->delete(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/delete/' . $banner->id
        );

        // Assert the response status
        $response->assertStatus(302);
    }


    /**
     * 06. Admin update banner status
     */
    public function test_admin_update_banner_status_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary banner setup
        $promotionSeeder = new TestPromotionSeeder();
        $banner = $promotionSeeder->initDataForBannerSetups([
            'name'              => 'Test Banner',
            'description'       => 'Banner description',
            'image'             => null,
            'banner_group'      => 'all',
            'start_date'        => now(),
            'end_date'          => now()->addDays(30),
            'total_redirection' => 0,
            'is_active'         => 1,
        ]);

        // Make the GET request to update banner status
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/status',
            ['id' => $banner->id]
        );


        $response = $this->call(
            'GET',
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/status',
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
                'id' => $banner->id,
                'status' => 0,
            ])
        );

        // Assert the response status
        $response->assertStatus(200);
    }


    /**
     * 07. Admin get trashed banners
     */
    public function test_admin_get_trashed_banners_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/trashed'
        );
        $response->assertStatus(200);
    }


    /**
     * 08. Admin restore banner
     */
    public function test_admin_restore_banner_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary banner setup
        $promotionSeeder = new TestPromotionSeeder();
        $banner = $promotionSeeder->initDataForBannerSetups([
            'name'              => 'test_banner',
            'description'       => 'Banner description',
            'banner_group'      => 'all',
            'start_date'        => now(),
            'end_date'          => now()->addDays(30),
            'total_redirection' => 0,
            'is_active'         => 1,
        ]);

        // Make the DELETE request to delete banner setup
        $this->delete(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/delete/' . $banner->id
        );

        //  Make the GET request to restore banner
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/promotion/banner-setup/restore/' . $banner->id
        );

        // Assert the response status
        $response->assertStatus(302);
    }
}
