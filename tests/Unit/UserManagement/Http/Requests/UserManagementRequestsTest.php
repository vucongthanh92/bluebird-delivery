<?php

namespace Tests\Unit\UserManagement\Http\Requests;

use Tests\TestCase;
use Modules\UserManagement\Http\Requests\CustomerLevelStoreUpdateRequest;
use Modules\UserManagement\Http\Requests\CustomerStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\CustomerWalletStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\DriverLevelStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\DriverStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\EmployeeStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\LevelAccessStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\RoleStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\WithdrawMethodInfoStoreAndUpdateApiRequest;
use Modules\UserManagement\Http\Requests\WithdrawMethodStoreOrUpdateRequest;
use Modules\UserManagement\Http\Requests\WithdrawRequestActionRequest;
use Modules\UserManagement\Http\Requests\WithdrawRequestMultipleActionRequest;
use Database\Factories\UserFactory;

class UserManagementRequestsTest extends TestCase
{

    // Set up the test environment and create a mock repository
    public function setUp(): void
    {
        parent::setUp();

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }

    /**
     * 01. DriverStoreOrUpdateRequest - authorize=true, required rule keys present
     */
    public function test_driver_store_or_update_request(): void
    {
        $request = new DriverStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertArrayHasKey('first_name', $rules);
        $this->assertArrayHasKey('last_name', $rules);
        $this->assertArrayHasKey('email', $rules);
        $this->assertArrayHasKey('phone', $rules);
        $this->assertArrayHasKey('identification_type', $rules);
        $this->assertArrayHasKey('identification_number', $rules);
    }

    /**
     * 02. WithdrawMethodStoreOrUpdateRequest - authorize=true, rules() keys present
     */
    public function test_withdraw_method_store_or_update_request(): void
    {
        $request = new WithdrawMethodStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertArrayHasKey('method_name', $rules);
        $this->assertArrayHasKey('field_type', $rules);
        $this->assertArrayHasKey('field_name', $rules);
        $this->assertArrayHasKey('placeholder_text', $rules);
        $this->assertArrayHasKey('is_default', $rules);
    }

    /**
     * 03. WithdrawMethodInfoStoreAndUpdateApiRequest - authorize=true, rules() keys
     */
    public function test_withdraw_method_info_store_and_update_api_request(): void
    {
        $request = new WithdrawMethodInfoStoreAndUpdateApiRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertArrayHasKey('method_id', $rules);
        $this->assertArrayHasKey('field_type', $rules);
        $this->assertArrayHasKey('field_name', $rules);
    }

    /**
     * 04. WithdrawRequestActionRequest - authorize=true, rules() has required keys
     */
    public function test_withdraw_request_action_request(): void
    {
        $request = new WithdrawRequestActionRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        // $this->assertArrayHasKey('id', $rules);
        $this->assertArrayHasKey('status', $rules);
    }

    /**
     * 05. WithdrawRequestMultipleActionRequest - authorize=true, rules() has ids key
     */
    public function test_withdraw_request_multiple_action_request(): void
    {
        $request = new WithdrawRequestMultipleActionRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertArrayHasKey('ids', $rules);
        $this->assertArrayHasKey('status', $rules);
    }

    /**
     * 06. CustomerWalletStoreOrUpdateRequest - authorize=true, rules keys
     */
    public function test_customer_wallet_store_or_update_request(): void
    {
        $request = new CustomerWalletStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertIsArray($rules);
        $this->assertNotEmpty($rules);
    }

    /**
     * 07. LevelAccessStoreOrUpdateRequest - authorize=true, instantiable
     */
    public function test_level_access_store_or_update_request(): void
    {
        $request = new LevelAccessStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $this->assertIsArray($request->rules());
    }

    /**
     * 08. RoleStoreOrUpdateRequest - authorize=true, instantiable
     */
    public function test_role_store_or_update_request(): void
    {
        $request = new RoleStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $this->assertIsArray($request->rules());
    }

    /**
     * 09. EmployeeStoreOrUpdateRequest - authorize=true, rules keys
     */
    public function test_employee_store_or_update_request(): void
    {
        $request = new EmployeeStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertArrayHasKey('first_name', $rules);
        $this->assertArrayHasKey('email', $rules);
    }

    /**
     * 10. CustomerStoreOrUpdateRequest - authorize=true, rules keys
     */
    public function test_customer_store_or_update_request(): void
    {
        $request = new CustomerStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $rules = $request->rules();
        $this->assertArrayHasKey('first_name', $rules);
        $this->assertArrayHasKey('phone', $rules);
    }

    /**
     * 11. CustomerLevelStoreUpdateRequest - authorize=true, instantiable
     */
    public function test_customer_level_store_update_request(): void
    {
        $request = new CustomerLevelStoreUpdateRequest();
        $this->assertTrue($request->authorize());
        $this->assertIsArray($request->rules());
    }

    /**
     * 12. DriverLevelStoreOrUpdateRequest - authorize=true, instantiable
     */
    public function test_driver_level_store_or_update_request(): void
    {
        $request = new DriverLevelStoreOrUpdateRequest();
        $this->assertTrue($request->authorize());
        $this->assertIsArray($request->rules());
    }
}
