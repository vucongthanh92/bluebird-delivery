<?php

namespace Tests\Unit\AuthManagement\Service;

use Mockery;
use Modules\AuthManagement\Service\AuthService;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Repository\OtpVerificationRepositoryInterface;
use Modules\UserManagement\Repository\UserRepositoryInterface;
use Tests\Unit\UnitTestCase;

class AuthServiceTest extends UnitTestCase
{
    public function test_check_client_route_for_customer_prefix(): void
    {
        $userRepo = Mockery::mock(UserRepositoryInterface::class);
        $otpRepo = Mockery::mock(OtpVerificationRepositoryInterface::class);

        $user = new User();
        $user->id = 'u1';
        $userRepo->shouldReceive('findOneBy')->once()->with(['phone' => '0123', 'user_type' => CUSTOMER])->andReturn($user);

        $service = new AuthService($userRepo, $otpRepo);

        $request = new class {
            public string $phone_or_email = '0123';
            public function route(): object
            {
                return new class {
                    public function getPrefix(): string
                    {
                        return '/api/v1/customer/auth';
                    }
                };
            }
        };

        $result = $service->checkClientRoute($request);
        $this->assertSame('u1', $result->id);
    }

    public function test_check_client_route_for_driver_prefix(): void
    {
        $userRepo = Mockery::mock(UserRepositoryInterface::class);
        $otpRepo = Mockery::mock(OtpVerificationRepositoryInterface::class);

        $user = new User();
        $user->id = 'u2';
        $userRepo->shouldReceive('findOneBy')->once()->with(['phone' => '0987', 'user_type' => DRIVER])->andReturn($user);

        $service = new AuthService($userRepo, $otpRepo);

        $request = new class {
            public string $phone_or_email = '0987';
            public function route(): object
            {
                return new class {
                    public function getPrefix(): string
                    {
                        return '/api/v1/driver/auth';
                    }
                };
            }
        };

        $result = $service->checkClientRoute($request);
        $this->assertSame('u2', $result->id);
    }

    public function test_update_login_user_delegates_to_repository(): void
    {
        $userRepo = Mockery::mock(UserRepositoryInterface::class);
        $otpRepo = Mockery::mock(OtpVerificationRepositoryInterface::class);

        $user = new User();
        $user->id = 'u3';
        $userRepo->shouldReceive('update')->once()->with('u3', ['is_online' => 1])->andReturn($user);

        $service = new AuthService($userRepo, $otpRepo);
        $result = $service->updateLoginUser('u3', ['is_online' => 1]);

        $this->assertSame('u3', $result->id);
    }
}

