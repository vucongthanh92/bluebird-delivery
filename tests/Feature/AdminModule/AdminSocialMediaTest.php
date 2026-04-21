<?php

namespace Tests\Feature\AdminModule;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestBusinessSettingSeeder;

class AdminSocialMediaTest extends TestCase
{
    /**
     * ==========================================
     * ADMIN SOCIAL MEDIA
     * ==========================================
     * 01. Admin get social media page
     * GET /admin/business/pages-media/social-media
     * ==========================================
     */
    public function test_admin_get_social_media_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/pages-media/social-media'
        );
        $response->assertStatus(200);
    }


    /**
     * 02. Admin store social link
     */
    public function test_admin_store_social_link_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'name' => 'test',
            'link' => 'test',
            'icon' => 'test',
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/store-social-link',
            $bodyRequest
        );

        $response->assertStatus(302);
    }

    /**
     * 03. Admin update social link
     */
    public function test_admin_update_social_link_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $socialLink = $businessSeeder->initDataSocialLink([
            'name'      => 'test',
            'link'      => 'test',
            'is_active' => 1,
        ]);

        // Prepare body request
        $bodyRequest = [
            'name' => 'Updated',
            'link' => 'test',
        ];

        // Act
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/update-social-link/' . $socialLink->id,
            $bodyRequest
        );

        // Assert
        $response->assertStatus(302);
    }


    /**
     * 04. Admin update social link status
     */
    public function test_admin_update_social_link_status_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $socialLink = $businessSeeder->initDataSocialLink([
            'name'      => 'test',
            'link'      => 'test',
            'is_active' => 1,
        ]);

        // Act
        $response = $this->call(
            'GET',
            $this->appConfig->restUrl . '/admin/business/pages-media/update-social-link-status',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Authorization' => session('customer_token'),
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
                'HTTP_zoneId' => $this->variables->zoneID,
            ],
            json_encode([
                'id' => $socialLink->id,
                'status' => 0,
            ])
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * 05. Admin delete social link
     */
    public function test_admin_delete_social_link_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $socialLink = $businessSeeder->initDataSocialLink([
            'name'      => 'test',
            'link'      => 'test',
            'is_active' => 1,
        ]);

        // Act
        $response = $this->delete(
            $this->appConfig->restUrl . '/admin/business/pages-media/delete-social-link',
            ['id' => $socialLink->id]
        );

        // Assert
        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN BUSINESS PAGE
     * ==========================================
     * 06. Admin get business pages
     * GET /admin/business/pages-media/business-page
     * ==========================================
     */
    public function test_admin_get_business_pages_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Act
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/pages-media/business-page'
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * 07. Admin update business pages
     */
    public function test_admin_update_business_pages_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'about_us'             => 'Updated about us content',
            'privacy_and_policy'  => 'Updated privacy policy',
            'terms_and_conditions' => 'Updated terms',
            'legal'                => 'Updated legal',
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/business-page/update',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN LANDING PAGE - INTRO SECTION
     * ==========================================
     * 08. Admin get intro section
     * GET /admin/business/pages-media/landing-page/intro-section
     * ==========================================
     */
    public function test_admin_get_intro_section_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/intro-section'
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * 09. Admin update intro section
     */
    public function test_admin_update_intro_section_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'title'       => 'Welcome',
            'sub_title'  => 'Subtitle',
            'description' => 'Description',
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/intro-section/update',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN LANDING PAGE - OUR SOLUTIONS
     * ==========================================
     * 10. Admin get our solutions section
     * GET /admin/business/pages-media/landing-page/our-solutions
     * ==========================================
     */
    public function test_admin_get_our_solutions_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/our-solutions'
        );
        $response->assertStatus(200);
    }


    /**
     * 11. Admin update our solutions intro
     */
    public function test_admin_update_our_solutions_intro_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'title'       => 'Our Solutions',
            'description' => 'Solutions description',
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/our-solutions/update-intro',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


    /**
     * 12. Admin add/update our solutions item
     */
    public function test_admin_add_our_solutions_item_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'title'       => 'Solution Item',
            'description' => 'Item description',
            'image'       => null,
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/our-solutions/update',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


    /**
     * 13. Admin update our solutions status
     */
    public function test_admin_update_our_solutions_status_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessConfig = $businessSeeder->initBusinessSetting([
            'key_name'      => 'our_solutions',
            'value'      => [
                'title' => 'Solution Item',
                'sub_title' => 'Item description',
            ],
            'settings_type' => 'landing_pages_settings',
        ]);

        // Act
        $response = $this->get(
            $this->appConfig->restUrl
                . '/admin/business/pages-media/landing-page/our-solutions/status' . '?id='
                . $businessConfig->id . '&status=1'
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * ==========================================
     * ADMIN LANDING PAGE - BUSINESS STATISTICS
     * ==========================================
     * 14. Admin get business statistics
     * GET /admin/business/pages-media/landing-page/business-statistics
     * ==========================================
     */
    public function test_admin_get_business_statistics_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/business-statistics'
        );
        $response->assertStatus(200);
    }


    /**
     * 15. Admin update business statistics
     */
    public function test_admin_update_business_statistics_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'business_statistics',
            'value'      => [
                'total_download' => [
                    'count' => "100",
                    'content' => '100',
                ],
                'complete_ride' => [
                    'count' => "100",
                    'content' => '100',
                ],
            ],
            'settings_type' => 'landing_pages_settings',
        ]);

        // Prepare body request
        $bodyRequest = [
            'total_trips'     => 1000,
            'total_customers' => 500,
            'total_drivers'   => 200,
        ];

        // Act
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/business-statistics/update',
            $bodyRequest
        );

        // Assert
        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN LANDING PAGE - TESTIMONIAL
     * ==========================================
     * 16. Admin get testimonial section
     * GET /admin/business/pages-media/landing-page/testimonial
     * ==========================================
     */
    public function test_admin_get_testimonial_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/testimonial'
        );

        $response->assertStatus(200);
    }


    /**
     * 17. Admin update testimonial
     */
    public function test_admin_update_testimonial_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name'      => 'testimonial',
            'value'      => [
                "reviewer_name" => "notail",
                "designation" => "test",
                "rating" => "5",
                "review" => "test",
                "status" => "1",
                "reviewer_image" => "2026-01-27-69789952cd9bb.png"
            ],
            'settings_type' => 'landing_pages_settings',
        ]);

        // Prepare body request
        $bodyRequest = [
            'name'        => 'John Doe',
            'designation' => 'Customer',
            'review'      => 'Great service!',
            'rating'      => 5,
        ];

        // Act
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/testimonial/update',
            $bodyRequest
        );

        // Assert
        $response->assertStatus(302);
    }


    /**
     * 18. Admin update testimonial status
     */
    public function test_admin_update_testimonial_status_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $config = $businessSeeder->initBusinessSetting([
            'key_name'      => 'testimonial',
            'value'      => [
                "reviewer_name" => "notail",
                "designation" => "test",
                "rating" => "5",
                "review" => "test",
                "status" => "1",
                "reviewer_image" => "2026-01-27-69789952cd9bb.png"
            ],
            'settings_type' => 'landing_pages_settings',
        ]);

        // Act
        $response = $this->call(
            'GET',
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/testimonial/status',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Authorization' => session('customer_token'),
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
                'HTTP_zoneId' => $this->variables->zoneID,
            ],
            json_encode([
                'id' => $config->id,
                'status' => 0,
            ])
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * ==========================================
     * ADMIN LANDING PAGE - CTA
     * ==========================================
     * 19. Admin get CTA section
     * GET /admin/business/pages-media/landing-page/cta
     * ==========================================
     */
    public function test_admin_get_cta_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessConfig = $businessSeeder->initBusinessSetting([
            'key_name'      => 'cta',
            'value'      => [
                "title" => "test",
                "sub_title" => "test sub",
                "play_store" => [
                    "user_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta",
                    "driver_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta"
                ],
                "app_store" => [
                    "user_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta",
                    "driver_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta"
                ]
            ],
            'settings_type' => 'landing_pages_settings',
        ]);

        // Act
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/cta'
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * 20. Admin update CTA
     */
    public function test_admin_update_cta_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $businessSeeder = new TestBusinessSettingSeeder();
        $businessConfig = $businessSeeder->initBusinessSetting([
            'key_name'      => 'cta',
            'value'      => [
                "title" => "test",
                "sub_title" => "test sub",
                "play_store" => [
                    "user_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta",
                    "driver_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta"
                ],
                "app_store" => [
                    "user_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta",
                    "driver_download_link" => "http:\/\/127.0.0.1:8000\/admin\/business\/pages-media\/landing-page\/cta"
                ]
            ],
            'settings_type' => 'landing_pages_settings',
        ]);

        // Prepare body request
        $bodyRequest = [
            'title'       => 'Get Started',
            'sub_title'   => 'Join us today',
            'button_text' => 'Sign Up',
        ];

        // Act
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/pages-media/landing-page/cta/update',
            $bodyRequest
        );

        // Assert
        $response->assertStatus(302);
    }
}
