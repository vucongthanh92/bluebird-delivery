<?php

namespace Tests\Feature\AdminModule;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestBusinessSettingSeeder;

class AdminSystemSettingTest extends TestCase
{
    /**
     * ==========================================
     * ADMIN ENVIRONMENT SETUP
     * ==========================================
     * 01. Admin get environment setup
     * GET /admin/business/environment-setup
     * ==========================================
     */
    public function test_admin_get_environment_setup_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/environment-setup'
        );
        $response->assertStatus(200);
    }


    /**
     * ==========================================
     * ADMIN CLEAN DATABASE
     * ==========================================
     * 03. Admin get clean database page
     * GET /admin/business/clean-database
     * ==========================================
     */
    public function test_admin_get_clean_database_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/clean-database'
        );
        $response->assertStatus(200);
    }


    /**
     * ==========================================
     * ADMIN LANGUAGES
     * ==========================================
     * 04. Admin get languages list
     * GET /admin/business/languages
     * ==========================================
     */
    public function test_admin_get_languages_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/languages'
        );
        $response->assertStatus(200);
    }


    /**
     * 05. Admin add new language
     */
    public function test_admin_add_new_language_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'code' => 'fr',
            'name' => 'French',
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/languages/add-new',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


    /**
     * 06. Admin update language status
     */
    public function test_admin_update_language_status_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $config = $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
                [
                    "id" => 2,
                    "code" => "fr",
                    "status" => 0,
                    "default" => false,
                    "direction" => "ltr"
                ]
            ],
            'settings_type' => 'language_settings',
        ]);

        // call API
        $response = $this->get(
            $this->appConfig->restUrl
                . '/admin/business/languages/update-status?code=fr'
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * 07. Admin update default language
     */
    public function test_admin_update_default_language_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $config = $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
                [
                    "id" => 2,
                    "code" => "fr",
                    "status" => 0,
                    "default" => false,
                    "direction" => "ltr"
                ]
            ],
            'settings_type' => 'language_settings',
        ]);

        // call API
        $response = $this->get(
            $this->appConfig->restUrl
                . '/admin/business/languages/update-default-status?code=fr'
        );

        // Assert
        $response->assertStatus(302);
    }


    /**
     * 08. Admin delete language
     */
    public function test_admin_delete_language_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $config = $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
                [
                    "id" => 2,
                    "code" => "fr",
                    "status" => 0,
                    "default" => false,
                    "direction" => "ltr"
                ]
            ],
            'settings_type' => 'language_settings',
        ]);

        // call API
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/languages/delete/fr'
        );

        // Assert
        $response->assertStatus(302);
    }


    /**
     * 09. Admin get translate page
     */
    public function test_admin_get_translate_page_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $config = $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
                [
                    "id" => 2,
                    "code" => "fr",
                    "status" => 0,
                    "default" => false,
                    "direction" => "ltr"
                ]
            ],
            'settings_type' => 'language_settings',
        ]);

        // call API
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/languages/translate/en'
        );

        // Assert
        $response->assertStatus(200);
    }


    /**
     * 10. Admin update translation
     */
    public function test_admin_update_translation_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // seed setting
        $businessSeeder = new TestBusinessSettingSeeder();
        $config = $businessSeeder->initBusinessSetting([
            'key_name'      => 'system_language',
            'value'      => [
                [
                    "id" => 1,
                    "code" => "en",
                    "status" => 1,
                    "default" => true,
                    "direction" => "ltr"
                ],
                [
                    "id" => 2,
                    "code" => "fr",
                    "status" => 0,
                    "default" => false,
                    "direction" => "ltr"
                ]
            ],
            'settings_type' => 'language_settings',
        ]);

        // call API
        $bodyRequest = [
            'code'      => 'en',
            'direction' => 'ltr',
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/languages/update',
            $bodyRequest
        );

        // Assert
        $response->assertStatus(302);
    }
}
