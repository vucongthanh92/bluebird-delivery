<?php

namespace Tests\Unit\UserManagement\Repository;

use App\Models\User as AppUser;
use Modules\AdminModule\Entities\ActivityLog;
use Modules\TransactionManagement\Entities\Transaction;
use Modules\UserManagement\Entities\AppNotification;
use Modules\UserManagement\Entities\DriverDetail;
use Modules\UserManagement\Entities\DriverTimeLog;
use Modules\UserManagement\Entities\LevelAccess;
use Modules\UserManagement\Entities\LoyaltyPointsHistory;
use Modules\UserManagement\Entities\ModuleAccess;
use Modules\UserManagement\Entities\OtpVerification;
use Modules\UserManagement\Entities\Role;
use Modules\UserManagement\Entities\TimeTrack;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Entities\UserAccount;
use Modules\UserManagement\Entities\UserAddress;
use Modules\UserManagement\Entities\UserLastLocation;
use Modules\UserManagement\Entities\UserLevel;
use Modules\UserManagement\Entities\WithdrawMethod;
use Modules\UserManagement\Entities\WithdrawRequest;
use Modules\UserManagement\Repositories\AppNotificationRepository;
use Modules\UserManagement\Repositories\CustomerLevelRepository;
use Modules\UserManagement\Repositories\CustomerRepository;
use Modules\UserManagement\Repositories\DriverDetailsRepository;
use Modules\UserManagement\Repositories\DriverLevelRepository;
use Modules\UserManagement\Repositories\DriverRepository;
use Modules\UserManagement\Repositories\DriverTimeLogRepository;
use Modules\UserManagement\Repositories\EmployeeRepository;
use Modules\UserManagement\Repositories\EmployeeRoleRepository;
use Modules\UserManagement\Repositories\LevelAccessRepository;
use Modules\UserManagement\Repositories\LoyaltyPointsHistoryRepository;
use Modules\UserManagement\Repositories\ModuleAccessRepository;
use Modules\UserManagement\Repositories\OtpVerificationRepository;
use Modules\UserManagement\Repositories\TimeTrackRepository;
use Modules\UserManagement\Repositories\UserAccountRepository;
use Modules\UserManagement\Repositories\UserLastLocationRepository;
use Modules\UserManagement\Repositories\UserRepository;
use Modules\UserManagement\Repositories\WithdrawRequestRepository;
use Modules\UserManagement\Repositories\WithdrawalMethodRepository;
use Tests\Unit\UnitTestCase;

class UserInterfaceRepositoriesTest extends UnitTestCase
{
    public function test_withdrawal_method_repository_constructs(): void
    {
        $repo = new WithdrawalMethodRepository(new WithdrawMethod());
        $this->assertInstanceOf(WithdrawalMethodRepository::class, $repo);
    }


    public function test_withdraw_request_repository_constructs(): void
    {
        $repo = new WithdrawRequestRepository(new WithdrawRequest());
        $this->assertInstanceOf(WithdrawRequestRepository::class, $repo);
    }

    public function test_user_repository_constructs(): void
    {
        $repo = new UserRepository(new User());
        $this->assertInstanceOf(UserRepository::class, $repo);
    }

    public function test_user_last_location_repository_constructs(): void
    {
        $repo = new UserLastLocationRepository(new UserLastLocation());
        $this->assertInstanceOf(UserLastLocationRepository::class, $repo);
    }

    public function test_user_account_repository_constructs(): void
    {
        $repo = new UserAccountRepository(new Transaction(), new UserAccount());
        $this->assertInstanceOf(UserAccountRepository::class, $repo);
    }

    public function test_time_track_repository_constructs(): void
    {
        $repo = new TimeTrackRepository(new TimeTrack());
        $this->assertInstanceOf(TimeTrackRepository::class, $repo);
    }

    public function test_otp_verification_repository_constructs(): void
    {
        $repo = new OtpVerificationRepository(new OtpVerification());
        $this->assertInstanceOf(OtpVerificationRepository::class, $repo);
    }

    public function test_module_access_repository_constructs(): void
    {
        $repo = new ModuleAccessRepository(new ModuleAccess());
        $this->assertInstanceOf(ModuleAccessRepository::class, $repo);
    }

    public function test_loyalty_points_history_repository_constructs(): void
    {
        $repo = new LoyaltyPointsHistoryRepository(new LoyaltyPointsHistory());
        $this->assertInstanceOf(LoyaltyPointsHistoryRepository::class, $repo);
    }

    public function test_level_access_repository_constructs(): void
    {
        $repo = new LevelAccessRepository(new LevelAccess());
        $this->assertInstanceOf(LevelAccessRepository::class, $repo);
    }

    public function test_employee_role_repository_constructs(): void
    {
        $repo = new EmployeeRoleRepository(new Role());
        $this->assertInstanceOf(EmployeeRoleRepository::class, $repo);
    }

    public function test_employee_repository_constructs(): void
    {
        $repo = new EmployeeRepository(new AppUser());
        $this->assertInstanceOf(EmployeeRepository::class, $repo);
    }

    public function test_driver_time_log_repository_constructs(): void
    {
        $repo = new DriverTimeLogRepository(new DriverTimeLog());
        $this->assertInstanceOf(DriverTimeLogRepository::class, $repo);
    }

    public function test_driver_repository_constructs(): void
    {
        $repo = new DriverRepository(new User());
        $this->assertInstanceOf(DriverRepository::class, $repo);
    }

    public function test_driver_level_repository_constructs(): void
    {
        $repo = new DriverLevelRepository(new UserLevel(), new ActivityLog());
        $this->assertInstanceOf(DriverLevelRepository::class, $repo);
    }

    public function test_driver_details_repository_constructs(): void
    {
        $repo = new DriverDetailsRepository(new DriverDetail());
        $this->assertInstanceOf(DriverDetailsRepository::class, $repo);
    }

    public function test_customer_repository_constructs(): void
    {
        $repo = new CustomerRepository(new User());
        $this->assertInstanceOf(CustomerRepository::class, $repo);
    }

    public function test_customer_level_repository_constructs(): void
    {
        $repo = new CustomerLevelRepository(new UserLevel());
        $this->assertInstanceOf(CustomerLevelRepository::class, $repo);
    }

    public function test_app_notification_repository_constructs(): void
    {
        $repo = new AppNotificationRepository(new UserAddress(), new AppNotification());
        $this->assertInstanceOf(AppNotificationRepository::class, $repo);
    }
}
