<?php

namespace Tests\Unit\AuthManagement\Http\Controllers;

require_once __DIR__ . '/../../../../Helpers/AuthApiControllerFunctionsMock.php';

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Mockery;
use Modules\AuthManagement\Http\Controllers\Api\New\AuthController;
use Modules\AuthManagement\Http\Requests\AuthApiRequest;
use Modules\AuthManagement\Service\Interface\AuthServiceInterface;
use Modules\TripManagement\Interfaces\TripRequestInterfaces;
use Modules\UserManagement\Service\Interface\CustomerLevelServiceInterface;
use Modules\UserManagement\Service\Interface\CustomerServiceInterface;
use Modules\UserManagement\Service\Interface\DriverLevelServiceInterface;
use Modules\UserManagement\Service\Interface\DriverServiceInterface;
use Modules\UserManagement\Service\Interface\OtpVerificationServiceInterface;
use Tests\TestCase;

class ApiNewAuthControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        unset($GLOBALS['__auth_api_business_config'], $GLOBALS['__auth_api_auth_mock']);
        parent::tearDown();
    }

    private function makeController(array $deps = []): AuthController
    {
        return new AuthController(
            $deps['trip'] ?? Mockery::mock(TripRequestInterfaces::class),
            $deps['customerService'] ?? Mockery::mock(CustomerServiceInterface::class),
            $deps['driverService'] ?? Mockery::mock(DriverServiceInterface::class),
            $deps['customerLevelService'] ?? Mockery::mock(CustomerLevelServiceInterface::class),
            $deps['driverLevelService'] ?? Mockery::mock(DriverLevelServiceInterface::class),
            $deps['authService'] ?? Mockery::mock(AuthServiceInterface::class),
            $deps['otpVerificationService'] ?? Mockery::mock(OtpVerificationServiceInterface::class),
        );
    }

    private function fakeModel(array $attributes = []): Model
    {
        $model = new class extends Model {
            protected $guarded = [];
            public $timestamps = false;
        };
        $model->forceFill($attributes);
        return $model;
    }

    private function fakeAuthUser(array $attributes = []): Model
    {
        return new class($attributes) extends Model {
            protected $guarded = [];
            public $timestamps = false;
            public array $tokens = [];

            public function __construct(array $attributes = [])
            {
                parent::__construct();
                $this->forceFill($attributes);
            }

            public function save(array $options = []): bool
            {
                return true;
            }

            public function createToken($name, array $scopes = []): object
            {
                return (object)['accessToken' => 'tok'];
            }

            public function isProfileVerified(): bool
            {
                return true;
            }
        };
    }

    public function test_login_returns_403_when_user_not_found(): void
    {
        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn(null);
        $controller = $this->makeController(['authService' => $authService]);

        $request = AuthApiRequest::create('/api/customer/auth/login', 'POST', ['password' => 'secret']);
        $response = $controller->login($request);

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_login_returns_too_many_attempt_when_temporarily_blocked(): void
    {
        $GLOBALS['__auth_api_business_config'] = [
            'maximum_login_hit' => 5,
            'temporary_login_block_time' => 60,
        ];
        $token = Mockery::mock();
        $token->shouldReceive('revoke')->once();
        $user = $this->fakeAuthUser();
        $user->tokens = [$token];
        $user->blocked_at = Carbon::now()->subSeconds(10);
        $user->is_temp_blocked = 1;

        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn($user);
        $controller = $this->makeController(['authService' => $authService]);

        $request = AuthApiRequest::create('/api/customer/auth/login', 'POST', ['password' => 'secret']);
        $response = $controller->login($request);

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_login_returns_202_when_verification_required_and_phone_not_verified(): void
    {
        $GLOBALS['__auth_api_business_config'] = [
            'customer_verification' => 1,
            'driver_verification' => 1,
        ];
        $token = Mockery::mock();
        $token->shouldReceive('revoke')->once();

        $user = $this->fakeAuthUser([
            'failed_attempt' => 0,
            'password' => 'hashed',
            'is_active' => 1,
            'user_type' => CUSTOMER,
            'phone_verified_at' => null,
            'id' => 'u1',
        ]);
        $user->tokens = [$token];
        $user->blocked_at = Carbon::now()->subMinutes(5);
        $user->is_temp_blocked = 0;

        Hash::shouldReceive('check')->twice()->andReturn(true);

        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn($user);
        $authService->shouldReceive('sendOtpToClient')->once()->with($user);

        $controller = $this->makeController(['authService' => $authService]);
        $request = AuthApiRequest::create('/api/customer/auth/login', 'POST', ['password' => 'correct']);
        $response = $controller->login($request);

        $this->assertSame(202, $response->getStatusCode());
    }

    public function test_login_returns_200_when_successfully_authenticated(): void
    {
        $GLOBALS['__auth_api_business_config'] = [
            'customer_verification' => 0,
            'driver_verification' => 0,
        ];
        $token = Mockery::mock();
        $token->shouldReceive('revoke')->once();
        $user = $this->fakeAuthUser([
            'failed_attempt' => 0,
            'password' => 'hashed',
            'is_active' => 1,
            'user_type' => CUSTOMER,
            'phone_verified_at' => Carbon::now(),
            'id' => 'u1',
        ]);
        $user->tokens = [$token];
        $user->blocked_at = Carbon::now()->subMinutes(5);
        $user->is_temp_blocked = 0;

        Hash::shouldReceive('check')->twice()->andReturn(true);

        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn($user);
        $authService->shouldReceive('update')->once()->andReturn($user);
        $controller = $this->makeController(['authService' => $authService]);

        $request = AuthApiRequest::create('/api/customer/auth/login', 'POST', ['password' => 'correct']);
        $response = $controller->login($request);
        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_delete_returns_403_for_driver_with_ongoing_trip_or_due_balance(): void
    {
        $driver = Mockery::mock(Model::class)->makePartial();
        $driver->user_type = DRIVER;
        $driver->userAccount = (object)['payable_balance' => 0, 'pending_balance' => 0, 'receivable_balance' => 0];
        $driver->shouldReceive('getDriverLastTrip')->once()->andReturn([1]);

        $driverService = Mockery::mock(DriverServiceInterface::class);
        $driverService->shouldReceive('findOne')->once()->andReturn($driver);
        $controller = $this->makeController(['driverService' => $driverService]);
        $GLOBALS['__auth_api_auth_mock'] = new \Modules\AuthManagement\Http\Controllers\Api\New\ApiAuthContextMock($driver, 'd1');

        $response = $controller->delete();
        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_delete_success_revokes_token_and_marks_deleted_at(): void
    {
        $token = Mockery::mock();
        $token->shouldReceive('revoke')->once();
        $driver = Mockery::mock(Model::class)->makePartial();
        $driver->id = 'd1';
        $driver->user_type = DRIVER;
        $driver->fcm_token = 'fcm';
        $driver->deleted_at = null;
        $driver->userAccount = (object)['payable_balance' => 0, 'pending_balance' => 0, 'receivable_balance' => 0];
        $driver->shouldReceive('getDriverLastTrip')->once()->andReturn([]);
        $driver->shouldReceive('token')->once()->andReturn($token);
        $driver->shouldReceive('save')->once();

        $driverService = Mockery::mock(DriverServiceInterface::class);
        $driverService->shouldReceive('findOne')->once()->andReturn($driver);
        $controller = $this->makeController(['driverService' => $driverService]);
        $GLOBALS['__auth_api_auth_mock'] = new \Modules\AuthManagement\Http\Controllers\Api\New\ApiAuthContextMock($driver, 'd1');

        $response = $controller->delete();
        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_send_otp_returns_403_on_validation_failure(): void
    {
        $controller = $this->makeController();
        $response = $controller->sendOtp(Request::create('/send-otp', 'POST', []));
        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_send_otp_returns_403_when_user_not_found(): void
    {
        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn(null);
        $controller = $this->makeController(['authService' => $authService]);

        $response = $controller->sendOtp(Request::create('/send-otp', 'POST', ['phone_or_email' => 'test@example.com']));
        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_send_otp_returns_too_many_attempt_when_resend_time_not_elapsed(): void
    {
        $GLOBALS['__auth_api_business_config'] = ['otp_resend_time' => 60];
        $user = $this->fakeModel(['id' => 'u1']);
        $otp = $this->fakeModel(['id' => 'otp-1', 'updated_at' => Carbon::now()->subSeconds(10)]);

        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn($user);
        $otpService = Mockery::mock(OtpVerificationServiceInterface::class);
        $otpService->shouldReceive('findOneBy')->once()->andReturn($otp);

        $controller = $this->makeController([
            'authService' => $authService,
            'otpVerificationService' => $otpService,
        ]);

        $response = $controller->sendOtp(Request::create('/send-otp', 'POST', ['phone_or_email' => 'test@example.com']));
        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_send_otp_deletes_old_record_and_sends_new_otp(): void
    {
        $GLOBALS['__auth_api_business_config'] = ['otp_resend_time' => 30];
        $user = $this->fakeModel(['id' => 'u1']);
        $otp = $this->fakeModel(['id' => 1, 'updated_at' => Carbon::now()->subMinutes(10)]);

        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn($user);
        $authService->shouldReceive('sendOtpToClient')->once()->with($user);
        $otpService = Mockery::mock(OtpVerificationServiceInterface::class);
        $otpService->shouldReceive('findOneBy')->once()->andReturn($otp);
        $otpService->shouldReceive('delete')->once()->with(1);

        $controller = $this->makeController([
            'authService' => $authService,
            'otpVerificationService' => $otpService,
        ]);

        $response = $controller->sendOtp(Request::create('/send-otp', 'POST', ['phone_or_email' => 'test@example.com']));
        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_otp_login_sends_otp_when_verification_enabled(): void
    {
        $GLOBALS['__auth_api_business_config'] = ['customer_verification' => 1];
        $user = $this->fakeModel(['id' => 'u1', 'user_type' => CUSTOMER]);
        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn($user);
        $authService->shouldReceive('sendOtpToClient')->once()->with($user);
        $controller = $this->makeController(['authService' => $authService]);

        $request = Request::create('/otp-login', 'POST', ['phone_or_email' => '12345678']);
        $response = $controller->otpLogin($request);
        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_forget_password_returns_403_on_validation_failure(): void
    {
        $controller = $this->makeController();
        $response = $controller->forgetPassword(Request::create('/forget-password', 'POST', []));
        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_forget_password_returns_403_when_user_not_found(): void
    {
        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn(null);
        $controller = $this->makeController(['authService' => $authService]);

        $response = $controller->forgetPassword(Request::create('/forget-password', 'POST', ['phone_or_email' => '12345678']));
        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_forget_password_sends_otp_and_returns_200(): void
    {
        $user = $this->fakeModel(['id' => 'u1']);
        $authService = Mockery::mock(AuthServiceInterface::class);
        $authService->shouldReceive('checkClientRoute')->once()->andReturn($user);
        $authService->shouldReceive('sendOtpToClient')->once()->with($user);
        $controller = $this->makeController(['authService' => $authService]);

        $response = $controller->forgetPassword(Request::create('/forget-password', 'POST', ['phone_or_email' => '12345678']));
        $this->assertSame(200, $response->getStatusCode());
    }
}
