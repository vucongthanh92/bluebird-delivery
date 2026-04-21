<?php

namespace Tests\Feature\AuthManagement;

use Database\Seeders\TestCreateCustomerAccountSeeder;
use Tests\TestCase;
use Database\Factories\UserFactory;
use Illuminate\Support\Facades\DB;

class AuthManagementTest extends TestCase
{
    public function test_get_admin_login_page()
    {
        $response = $this->get($this->appConfig->restUrl . $this->appConfig->authLogin);
        $response->assertStatus(200)->assertViewIs('authmanagement::login');
    }

    public function test_post_admin_login()
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);
    }

    public function test_get_admin_logout()
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->authLogout);
        $response->assertStatus(302)
            ->assertRedirect(route('admin.auth.login'));
    }



    /**
     * ==========================================
     * CUSTOMER AUTH - REGISTRATION
     * ==========================================
     * 01. Customer registration success
     * POST /api/customer/auth/registration
     * ==========================================
     */
    public function test_customer_registration_success_200(): void
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Act: Call customer registration API
        $res = $this->postJson(
            $this->appConfig->restUrl . '/api/customer/auth/registration',
            [
                'first_name' => 'John',
                'last_name'  => 'Doe',
                'email'      => 'john@example.com',
                'phone'      => '+1234567890',
                'password'   => 'password123',
            ]
        );

        $res->assertStatus(200);
        $this->assertDatabaseHas('users', [
            'email'     => 'john@example.com',
            'user_type' => 'customer',
        ]);
    }



    /**
     * ==========================================
     * CUSTOMER AUTH - FORGET PASSWORD
     * ==========================================
     * 02. Customer forget password success
     * POST /api/customer/auth/forget-password
     * ==========================================
     */
    public function test_customer_forget_password_success_200(): void
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Act: Call customer forget password API
        $res = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
        ])->postJson(
            $this->appConfig->restUrl . '/api/customer/auth/forget-password',
            [
                'phone_or_email' => $customerInfo->phone,
            ]
        );

        $res->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message' => "Successfully loaded",
        ]);
    }



    /**
     * ==========================================
     * CUSTOMER AUTH - RESET PASSWORD
     * ==========================================
     * 03. Customer reset password success
     * POST /api/customer/auth/reset-password
     * ==========================================
     */
    public function test_customer_reset_password_success_200(): void
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // First request OTP
        $this->postJson(
            $this->appConfig->restUrl . '/api/customer/auth/forget-password',
            ['phone_or_email' => $customerInfo->phone]
        );

        // Get OTP from database (assuming it's stored)
        $otp = DB::table('otp_verifications')
            ->where('phone_or_email', $customerInfo->phone)
            ->latest()
            ->first();

        // Act: Call customer reset password API
        $res = $this->postJson(
            $this->appConfig->restUrl . '/api/customer/auth/reset-password',
            [
                'phone_or_email'  => $customerInfo->phone,
                'otp'              => $otp->otp ?? '123456',
                'password'         => 'newpassword123',
                'confirm_password' => 'newpassword123',
            ]
        );

        // Assert response
        $res->assertStatus(200);
    }



    /**
     * ==========================================
     * CUSTOMER AUTH - SEND OTP
     * ==========================================
     * 04. Customer send OTP success
     * POST /api/customer/auth/send-otp
     * ==========================================
     */
    public function test_customer_send_otp_success_200(): void
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Act: Call customer send OTP API
        $res = $this->postJson(
            $this->appConfig->restUrl . '/api/customer/auth/send-otp',
            [
                'phone_or_email' => $customerInfo->phone,
            ]
        );

        $res->assertStatus(200);
    }


    /**
     * ==========================================
     * CUSTOMER AUTH - OTP LOGIN
     * ==========================================
     * 05. Customer OTP login success
     * POST /api/customer/auth/otp-login
     * ==========================================
     */
    public function test_customer_otp_login_success_200(): void
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Send OTP first
        $this->postJson(
            $this->appConfig->restUrl . '/api/customer/auth/send-otp',
            ['phone_or_email' => $customerInfo->phone]
        );

        $otp = DB::table('otp_verifications')
            ->where('phone_or_email', $customerInfo->phone)
            ->latest()
            ->first();

        $res = $this->postJson(
            $this->appConfig->restUrl . '/api/customer/auth/otp-login',
            [
                'phone_or_email' => $customerInfo->phone,
                'otp'   => $otp->otp ?? '123456',
            ]
        );

        $res->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message' => "Successfully loaded",
        ]);
    }
}
