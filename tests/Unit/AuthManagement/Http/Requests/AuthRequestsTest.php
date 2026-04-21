<?php

namespace Tests\Unit\AuthManagement\Http\Requests;

use Modules\AuthManagement\Http\Requests\AuthApiRequest;
use Modules\AuthManagement\Http\Requests\ChangePasswordRequest;
use Modules\AuthManagement\Http\Requests\UserRegisterApiRequest;
use PHPUnit\Framework\TestCase;

class AuthRequestsTest extends TestCase
{
    public function test_auth_api_request_rules_and_authorize(): void
    {
        $request = new AuthApiRequest();
        $this->assertTrue($request->authorize());
        $this->assertSame([
            'phone_or_email' => 'required',
            'password' => 'required',
        ], $request->rules());
    }

    public function test_user_register_api_request_rules_and_authorize(): void
    {
        $request = new UserRegisterApiRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertArrayHasKey('first_name', $rules);
        $this->assertArrayHasKey('phone', $rules);
        $this->assertArrayHasKey('password', $rules);
        $this->assertArrayHasKey('identity_images.*', $rules);
    }

    public function test_change_password_request_rules_and_authorize(): void
    {
        $request = new ChangePasswordRequest();
        $this->assertTrue($request->authorize());
        $this->assertSame([
            'password' => 'required',
            'new_password' => 'required|min:8|different:password',
        ], $request->rules());
    }
}

