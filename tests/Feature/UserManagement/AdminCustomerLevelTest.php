<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Modules\UserManagement\Database\Factories\UserLevelFactory;
use Illuminate\Support\Facades\DB;
use Database\Seeders\TestCreateCustomerAccountSeeder;

class AdminCustomerLevelTest extends TestCase
{
    /* test admin customer level management
    * =========================================
    * ADMIN CUSTOMER LEVEL
    * =========================================
    * 01. Admin Customer Level Get Index Page
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_level_get_index_page(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminCustomerLevelPageIndex);
        $response->assertStatus(200)
            ->assertViewIs('usermanagement::admin.customer.level.index');
    }



    /* test admin customer level management
    * =========================================
    * ADMIN CUSTOMER LEVEL
    * =========================================
    * 02. Admin Customer Level Get Create Page
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_level_get_create_page(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminCustomerLevelPageCreate);
        $response->assertStatus(200)
            ->assertViewIs('usermanagement::admin.customer.level.create');
    }



    /* test admin customer level management
    * =========================================
    * ADMIN CUSTOMER LEVEL
    * =========================================
    * 03. Admin Customer Level Post Create Page
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_level_post_store_level(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // create a data customer Level test: createCustomerLevelReq
        $cusLevelReq = (new UserLevelFactory())->createCustomerLevelReq()->make();

        $sequence = DB::table('user_levels')->where('user_type', 'customer')->count() + 1;
        $bodyRequest = [
            'sequence' => $sequence,
            'name' => $cusLevelReq->name,
            'reward_type' => $cusLevelReq->reward_type,
            'reward_amount' => $cusLevelReq->reward_amount,
            'minimum_ride_complete' => $cusLevelReq->minimum_ride_complete,
            'targeted_ride' => $cusLevelReq->targeted_ride,
            'targeted_ride_point' => $cusLevelReq->targeted_ride_point,
            'targeted_amount' => $cusLevelReq->targeted_amount,
            'targeted_amount_point' => $cusLevelReq->targeted_amount_point,
            'targeted_cancel' => $cusLevelReq->targeted_cancel,
            'targeted_cancel_point' => $cusLevelReq->targeted_cancel_point,
            'targeted_review' => $cusLevelReq->targeted_review,
            'targeted_review_point' => $cusLevelReq->targeted_review_point,
            'image' => $cusLevelReq->image,
        ];

        $response = $this->postJson($this->appConfig->restUrl
            . $this->appConfig->adminCustomerLevelStore, $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('user_levels', [
            'name' => $bodyRequest['name'],
        ]);
    }



    /* test admin customer level management
    * =========================================
    * ADMIN CUSTOMER LEVEL
    * =========================================
    * 04. Admin Customer Level Get Edit Page
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_level_get_edit_page(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $seeder->createdCustomerLevel();

        $response = $this->get($this->appConfig->restUrl .
            str_replace("{id}", $seeder::$levelID, $this->appConfig->adminCustomerLevelEdit));

        $response->assertStatus(200)->assertViewIs('usermanagement::admin.customer.level.edit');
    }

    /* test admin customer level management
    * =========================================
    * ADMIN CUSTOMER LEVEL
    * =========================================
    * 05. Admin Customer Level Put Update
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_level_put_update(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $seeder->createdCustomerLevel();

        $cusLevelReq = (new UserLevelFactory())->updateCustomerLevelReq()->make();
        $bodyRequest = [
            'name' =>  $cusLevelReq->name,
            'reward_type' => $cusLevelReq->reward_type,
            'reward_amount' => $cusLevelReq->reward_amount,
            'minimum_ride_complete' => $cusLevelReq->minimum_ride_complete,
            'targeted_ride' => $cusLevelReq->targeted_ride,
            'targeted_ride_point' => $cusLevelReq->targeted_ride_point,
            'minimum_earn_amount' => $cusLevelReq->minimum_earn_amount,
            'targeted_amount' => $cusLevelReq->targeted_amount,
            'targeted_amount_point' => $cusLevelReq->targeted_amount_point,
            'maximum_cancellation_rate' => $cusLevelReq->maximum_cancellation_rate,
            'targeted_cancel' => $cusLevelReq->targeted_cancel,
            'targeted_cancel_point' => $cusLevelReq->targeted_cancel_point,
            'minimum_review_receive' => $cusLevelReq->minimum_review_receive,
            'targeted_review' => $cusLevelReq->targeted_review,
            'targeted_review_point' => $cusLevelReq->targeted_review_point,
        ];

        $response = $this->put(
            $this->appConfig->restUrl . str_replace("{id}", $seeder::$levelID, $this->appConfig->adminCustomerLevelUpdate),
            $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('user_levels', [
                'id'   => $seeder::$levelID,
                'name' => $bodyRequest['name'],
            ]);
    }



    /* test admin customer level management
    * =========================================
    * ADMIN CUSTOMER LEVEL
    * =========================================
    * 06. Admin Customer Level Put Update
    * flow admin panel
    * @param Request $request
    * @return void
    * =========================================
    */
    public function test_admin_customer_level_get_log(): void
    {
        // login with admin user
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // call function update customer_level to create log
        $this->test_admin_customer_level_put_update();

        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $response = $this->get($this->appConfig->restUrl . $this->appConfig->adminCustomerLevelLog);

        $response->assertStatus(200)
            ->assertViewIs("adminmodule::activity-log");
    }
}
