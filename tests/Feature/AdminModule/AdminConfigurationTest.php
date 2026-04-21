<?php

namespace Tests\Feature\AdminModule;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestFirebasePushNotificationSeeder;
use Database\Seeders\TestThirdPartyConfigSeeder;
use Database\Seeders\TestBusinessSettingSeeder;

class AdminConfigurationTest extends TestCase
{
    /**
     * ==========================================
     * ADMIN NOTIFICATION CONFIGURATION
     * ==========================================
     * 01. Admin get notification configuration
     * GET /admin/business/configuration/notification
     * ==========================================
     */
    public function test_admin_get_notification_configuration_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $seeder = new TestFirebasePushNotificationSeeder();
        $seeder->initFirebasePushNotification([
            'name'   => 'new_ride_request_notification',
            'value'  => 'you_have_a_new_request',
            'status' => true,
        ]);

        // Make the API call to get notification configuration
        $response = $this->get($this->appConfig->restUrl . '/admin/business/configuration/notification');
        $response->assertStatus(200)
            ->assertViewIs('businessmanagement::admin.configuration.notification');
    }


    /**
     * 02. Admin store notification configuration
     */
    public function test_admin_store_notification_configuration_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $bodyRequest = [
            'key_name' => 'test_notification',
            'server_key'    => json_encode(['status' => 1]),
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/configuration/notification/store',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


    /**
     * 03. Admin store push notification
     */
    public function test_admin_store_push_notification_success_302(): void
    {
        // Admin login
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Firebase Push Notification
        $seeder = new TestFirebasePushNotificationSeeder();
        $seeder->initFirebasePushNotification([
            'name'   => 'new_ride_request_notification',
            'value'  => 'you_have_a_new_request',
            'status' => true,
        ]);

        $bodyRequest = [
            'notification' => [
                'new_ride_request_notification' => [
                    'value' => 'Trip request notification text'
                ],
            ]
        ];

        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/configuration/notification/push/store',
            $bodyRequest
        );

        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN PAYMENT CONFIGURATION
     * ==========================================
     * 04. Admin get payment configuration
     * GET /admin/business/configuration/third-party/payment-method
     * ==========================================
     */
    public function test_admin_get_payment_configuration_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Admin login
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Third Party Payment Configuration
        $value = [
            'gateway' => 'mercadopago',
            "mode" => "test",
            "gateway_title" => "Test Gateway",
            "status" => "1",
            "public_key" => "test_key",
            "access_token" => "token_123"
        ];

        $configSeeder = new TestThirdPartyConfigSeeder();
        $configSeeder->initData([
            'key_name' => 'mercadopago',
            'live_values' => $value,
            'test_values' => $value,
            'settings_type' => PAYMENT_CONFIG,
            'mode' => 'test',
            'is_active' => true,
            'additional_data' => null,
        ]);

        // Make the API call to get payment configuration
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/payment-method'
        );

        // assert response status
        $response->assertStatus(200);
    }


    /**
     * 05. Admin update payment configuration
     */
    public function test_admin_update_payment_configuration_success_200(): void
    {
        // Admin login
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Third Party Payment Configuration
        $value = [
            'gateway' => 'mercadopago',
            "mode" => "test",
            "gateway_title" => "Test Gateway",
            "status" => "1",
            "public_key" => "test_key",
            "access_token" => "token_123"
        ];

        $configSeeder = new TestThirdPartyConfigSeeder();
        $configSeeder->initData([
            'key_name' => 'mercadopago',
            'live_values' => $value,
            'test_values' => $value,
            'settings_type' => PAYMENT_CONFIG,
            'mode' => 'test',
            'is_active' => true,
            'additional_data' => null,
        ]);

        // Prepare request body
        $bodyRequest = [
            'settings_type' => 'mercadopago',
            "gateway" => "mercadopago",
            "mode" => "test",
            "gateway_title" => "Test Gateway",
            "status" => "1",
            "public_key" => "test_key",
            "access_token" => "token_123"
        ];

        // Make the API call to update payment configuration
        $response = $this->put(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/payment-method/update',
            $bodyRequest
        );

        // assert response status
        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN SMS CONFIGURATION
     * ==========================================
     * 06. Admin get SMS configuration
     * GET /admin/business/configuration/third-party/sms-gateway
     * ==========================================
     */
    public function test_admin_get_sms_configuration_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Admin login
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Third Party SMS Configuration
        $value = [
            "gateway" => "twilio",
            "mode" => "test",
            "status" => "0",
            "sid" => null,
            "messaging_service_sid" => null,
            "token" => null,
            "from" => null,
            "otp_template" => null
        ];

        $configSeeder = new TestThirdPartyConfigSeeder();
        $configSeeder->initData([
            'key_name' => 'twilio',
            'live_values' => $value,
            'test_values' => $value,
            'settings_type' => SMS_CONFIG,
            'mode' => 'test',
            'is_active' => true,
            'additional_data' => null,
        ]);

        // Make the API call to get SMS configuration
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/sms-gateway'
        );

        // assert response status
        $response->assertStatus(200);
    }


    /**
     * 07. Admin update SMS configuration
     */
    public function test_admin_update_sms_configuration_success_200(): void
    {
        // Admin login
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Initialize test data for Third Party SMS Configuration
        $value = [
            "gateway" => "twilio",
            "mode" => "test",
            "status" => "0",
            "sid" => null,
            "messaging_service_sid" => null,
            "token" => null,
            "from" => null,
            "otp_template" => null
        ];

        $configSeeder = new TestThirdPartyConfigSeeder();
        $configSeeder->initData([
            'key_name' => 'twilio',
            'live_values' => $value,
            'test_values' => $value,
            'settings_type' => SMS_CONFIG,
            'mode' => 'test',
            'is_active' => true,
            'additional_data' => null,
        ]);

        // Prepare request body
        $bodyRequest = [
            'settings_type' => 'twilio',
            "gateway" => "twilio",
            "mode" => "test",
            "gateway_title" => "Test Gateway",
            "status" => "1",
            "public_key" => "test_key",
            "access_token" => "token_123"
        ];

        // Make the API call to update SMS configuration
        $response = $this->put(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/sms-gateway/update',
            $bodyRequest
        );

        // assert response status
        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN EMAIL CONFIGURATION
     * ==========================================
     * 08. Admin get email configuration
     * GET /admin/business/configuration/third-party/email-config
     * ==========================================
     */
    public function test_admin_get_email_configuration_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name' => 'smtp_email_configuration',
            'value' => [
                "mailer_name" => "Gmail",
                "host" => "localhost",
                "driver" => "smtp",
                "port" => "80",
                "username" => "",
                "email_id" => "12",
                "encryption" => "ttl",
                "password" => "123456"
            ],
            'settings_type' => EMAIL_CONFIG,
        ]);

        // Make the API call to get email configuration
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/email-config'
        );

        // assert response status
        $response->assertStatus(200);
    }


    /**
     * 09. Admin update email configuration
     */
    public function test_admin_update_email_configuration_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name' => 'smtp_email_configuration',
            'value' => [
                "mailer_name" => "Gmail",
                "host" => "localhost",
                "driver" => "smtp",
                "port" => "80",
                "username" => "",
                "email_id" => "12",
                "encryption" => "ttl",
                "password" => "123456"
            ],
            'settings_type' => EMAIL_CONFIG,
        ]);

        // Prepare request body
        $bodyRequest = [
            'mailer'     => 'smtp',
            'host'       => 'smtp.example.com',
            'port'       => 587,
            'username'   => 'test@example.com',
            'password'   => 'password',
            'encryption' => 'tls',
        ];

        // Make the API call to update email configuration
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/email-config/update',
            $bodyRequest
        );

        // assert response status
        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN RECAPTCHA CONFIGURATION
     * ==========================================
     * 10. Admin get recaptcha configuration
     * GET /admin/business/configuration/third-party/recaptcha
     * ==========================================
     */
    public function test_admin_get_recaptcha_configuration_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name' => 'recaptcha',
            'value' => [
                "status" => "0",
                "site_key" => "test",
                "secret_key" => "123"
            ],
            'settings_type' => RECAPTCHA,
        ]);

        // Make the API call to get recaptcha configuration
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/recaptcha'
        );

        // assert response status
        $response->assertStatus(200);
    }


    /**
     * 11. Admin update recaptcha configuration
     */
    public function test_admin_update_recaptcha_configuration_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name' => 'recaptcha',
            'value' => [
                "status" => "0",
                "site_key" => "test",
                "secret_key" => "123"
            ],
            'settings_type' => RECAPTCHA,
        ]);

        // Prepare request body
        $bodyRequest = [
            'site_key'   => 'test_site_key',
            'secret_key' => 'test_secret_key',
            'status'     => 1,
        ];

        // Make the API call to update recaptcha configuration
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/recaptcha/update',
            $bodyRequest
        );

        // assert response status
        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN GOOGLE MAP CONFIGURATION
     * ==========================================
     * 12. Admin get google map configuration
     * GET /admin/business/configuration/third-party/google-map
     * ==========================================
     */
    public function test_admin_get_google_map_configuration_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name' => 'google_map_api',
            'value' => [
                "map_api_key" => "test",
                "map_api_key_server" => "test"
            ],
            'settings_type' => 'google_map_api',
        ]);

        // Make the API call to get google map configuration
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/google-map'
        );

        // assert response status
        $response->assertStatus(200);
    }


    /**
     * 13. Admin update google map configuration
     */
    public function test_admin_update_google_map_configuration_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name' => 'google_map_api',
            'value' => [
                "map_api_key" => "test",
                "map_api_key_server" => "test"
            ],
            'settings_type' => 'google_map_api',
        ]);

        // Prepare request body
        $bodyRequest = [
            'map_api_key_server' => 'test_api_key',
            'map_api_key_client' => 'test_client_key',
        ];

        // Make the API call to update google map configuration
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/configuration/third-party/google-map/update',
            $bodyRequest
        );

        // assert response status
        $response->assertStatus(302);
    }
}
