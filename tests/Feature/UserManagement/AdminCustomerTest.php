<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Modules\UserManagement\Database\Factories\UserManagementFactory;
use Database\Seeders\TestCreateCustomerAccountSeeder;

class AdminCustomerTest extends TestCase
{
    /* test admin customer management
    * =========================================
    * ADMIN CUSTOMER MANAGEMENT
    * =========================================
    * 01. Admin Customer Get Index Page
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_get_index_page(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminCustomerPageIndex);
        $response->assertStatus(200)
            ->assertViewIs('usermanagement::admin.customer.index');
    }



    /* test admin customer management
    * =========================================
    * ADMIN CUSTOMER MANAGEMENT
    * =========================================
    * 02. Admin Customer Get Create Page
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_get_create_page(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminCustomerPageCreate);
        $response->assertStatus(200)
            ->assertViewIs('usermanagement::admin.customer.create');
    }



    /* test admin customer management
    * =========================================
    * ADMIN CUSTOMER MANAGEMENT
    * =========================================
    * 03. Admin Customer Post Store
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_post_store(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $seeder->createdCustomerLevel();

        // create a data customer test: createCustomerReq
        $customerReq = (new UserManagementFactory())->createCustomerReq()->make();
        $bodyRequest = [
            'first_name' => $customerReq->first_name,
            'last_name' => $customerReq->last_name,
            'email' => $customerReq->email,
            'phone' => $customerReq->phone,
            'identification_number' => $customerReq->identification_number,
            'identification_type' => $customerReq->identification_type,
            'profile_image' => $customerReq->profile_image,
            'password' => $customerReq->password,
            'confirm_password' => $customerReq->confirm_password,
        ];

        $response = $this->postJson($this->appConfig->restUrl
            . $this->appConfig->adminCustomerStore, $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'email'     => $customerReq->email,
            'phone'     => $customerReq->phone,
            'user_type' => 'customer',
        ]);
    }



    /* test admin customer management
    * =========================================
    * ADMIN CUSTOMER MANAGEMENT
    * =========================================
    * 04. Admin Customer Get Show Page
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_get_show(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $seeder->createCustomer();

        $response = $this->get($this->appConfig->restUrl
            . str_replace("{id}", $seeder::$customerID, $this->appConfig->adminCustomerShowPage));

        $response->assertStatus(200)
            ->assertViewIs('usermanagement::admin.customer.details');
    }



    /* test admin customer management
    * =========================================
    * ADMIN CUSTOMER MANAGEMENT
    * =========================================
    * 05. Admin Customer Put Update Info
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_put_update_info(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $seeder->createCustomer();

        $bodyRequest = [
            'first_name' => "Customer",
            'last_name' => "updated",
            'email' => "",
            'identification_type' => "passport",
            'identification_number' => "123456789",
            'phone' => "+85200000002",
            'password' => null,
            'confirm_password' => null,
        ];

        $response = $this->put(
            $this->appConfig->restUrl . str_replace("{id}", $seeder::$customerID, $this->appConfig->adminCustomerUpdate),
            $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
                'id'   => $seeder::$customerID,
                'first_name' => $bodyRequest['first_name'],
                'last_name' => $bodyRequest['last_name'],
            ]);
    }
}
