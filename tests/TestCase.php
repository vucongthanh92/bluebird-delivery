<?php

namespace Tests;

use Illuminate\Testing\TestResponse;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use Modules\UserManagement\Database\Factories\UserLevelFactory;
use Database\Seeders\AdminUserSeeder;
use Database\Seeders\AdminUserWalletSeeder;
use Database\Seeders\TestCreateZoneSeeder;
use Database\Seeders\TestBusinessSettingSeeder;
use Database\Seeders\TestOauthClientsSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Illuminate\Support\Str;
use Tests\Constants\TestConstants;
use Tests\Helpers\MockupHelper;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;
    use RefreshDatabase;
    use WithFaker;
    use MockupHelper;

    protected $appConfig;
    protected $variables;

    public function setUp(): void
    {
        parent::setUp();

        // Mock external services
        $this->mockExternalServices();

        // Seed the database with necessary data
        $this->seed([
            AdminUserSeeder::class, // create mock data for admin user
            AdminUserWalletSeeder::class, // create mock data for admin user wallet
            TestBusinessSettingSeeder::class, // create mock data for business settings
            TestOauthClientsSeeder::class, // create mock data for oauth clients
            TestCreateZoneSeeder::class // create mock data for create zone
        ]);

        // Set up variables for tests
        $this->variables = (object) [
            'zoneID' => TestCreateZoneSeeder::$zoneID,
        ];

        // *** Initialize appConfig with REST API URLs
        $baseURL = env('APP_URL', 'http://localhost');
        if (!Str::startsWith($baseURL, [PROTOCOL_HTTP, PROTOCOL_HTTPS])) {
            $baseURL = PROTOCOL_HTTP . $baseURL;
        }

        $this->appConfig = (object) array_merge([
            'restUrl' => $baseURL,
        ],  TestConstants::$configEndPoint);
    }



    /**
    * =========================================
    * SHARED FUNCTION - SETUP DATA
    * =========================================
    * 1. Setup Data Test Flow Driver
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function setupDriverAccountForTestDA($req = null)
    {
        if (!$req) {
            $req = array('testcase_key' => '');
        }

        $seeder = new TestCreateDriverAccountSeeder();
        $seeder->initDriverData($req);

        return (object) [
            "driverID" => $seeder::$driverID,
            "phone" => $seeder::$driverPhone,
            "password" => $seeder::$driverPwd,
        ];
    }



    /**
    * =========================================
    * SHARED FUNCTION - Authentication
    * =========================================
    * 1. Base Flow Admin Login
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminLogin($req)
    {
        $bodyReq = [
            'email' => $req->email,
            'password' => $req->password,
        ];

        $response = $this->post($this->appConfig->restUrl . $this->appConfig->authLogin, $bodyReq);
        $response->assertStatus(302)->assertRedirect(route('admin.dashboard'));
    }


    /**
    * =========================================
    * SHARED FUNCTION - Admin Vehicle Attribute
    * =========================================
    * 3. Base Flow Admin Vehicle Create Attribute Brand
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminVehicleCreateAttributeBrand($req): String
    {
         $bodyRequest = [
            'brand_name' => $req->brand_name,
            'short_desc' => $req->short_desc,
            'brand_logo' => $req->brand_logo,
        ];

        $response = $this->postJson($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeStoreBrand, $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('vehicle_brands', [
            'name' => $req->brand_name,
        ]);

        $currentBrand = DB::table('vehicle_brands')->where('name', $req['brand_name'])->first();
        return $currentBrand->id;
    }



    /**
    * =========================================
    * SHARED FUNCTION - Admin Vehicle Attribute
    * =========================================
    * 4. Base Flow Admin Vehicle Hard Delete Attribute Brand
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminVehicleHardDeleteAttributeBrand($brandID): TestResponse
    {
        $response = $this->delete($this->appConfig->restUrl
            . str_replace("{id}", $brandID, $this->appConfig->adminVehicleAttributeHardDeleteBrand));
        return $response;
    }



    /**
    * =========================================
    * SHARED FUNCTION - Admin Vehicle Attribute
    * =========================================
    * 5. Base Flow Admin Vehicle Soft Delete Attribute Brand
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminVehicleSoftDeleteAttributeBrand($brandID)
    {
        $response = $this->delete($this->appConfig->restUrl
            . str_replace("{id}", $brandID, $this->appConfig->adminVehicleAttributeSoftDeleteBrand));

        $response->assertStatus(302)
            ->assertRedirect(route('admin.vehicle.attribute-setup.brand.index'));

        $this->assertSoftDeleted('vehicle_brands', [
                'id' => $brandID,
            ]);
    }



    /**
    * =========================================
    * SHARED FUNCTION - Admin Vehicle Attribute
    * =========================================
    * 6. Base Flow Admin Vehicle Create Attribute Model
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminVehicleCreateAttributeModel($req)
    {
        $res = $this->postJson($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeStoreModel, $req);

        $res->assertStatus(302);
        $this->assertDatabaseHas('vehicle_models', [
                'name' => $req['name'],
                'brand_id' => $req['brand_id'],
            ]);

        $currentModel = DB::table('vehicle_models')->where('name', $req['name'])->first();
        return $currentModel->id;
    }




    /**
    * =========================================
    * SHARED FUNCTION - Admin Vehicle Attribute
    * =========================================
    * 7. Base Flow Admin Vehicle Soft Delete Attribute Model
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminVehicleAttributeSoftDeleteModel($modelID)
    {
        $res = $this->delete($this->appConfig->restUrl
            . str_replace("{id}", $modelID, $this->appConfig->adminVehicleAttributeDeleteModel));

        $res->assertStatus(302)->assertRedirect(route('admin.vehicle.attribute-setup.model.index'));

        $this->assertSoftDeleted('vehicle_models', [
            'id' => $modelID,
        ]);
    }



    /**
    * =========================================
    * SHARED FUNCTION - Admin Vehicle Attribute
    * =========================================
    * 8. Base Flow Admin Vehicle Create Attribute Category
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminVehicleAttributeCreateCategory($req): String
    {
         $bodyRequest = [
            'category_name'  => $req->category_name,
            'type'           => $req->type,
            'short_desc'     => $req->short_desc,
            'category_image' => $req->category_image,
        ];

        $response = $this->postJson($this->appConfig->restUrl
            . $this->appConfig->adminVehicleAttributeStoreCategory, $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('vehicle_categories', [
            'name' => $req->category_name,
        ]);

        $category = DB::table('vehicle_categories')->where('name', $req['category_name'])->first();
        return $category->id;
    }



    /**
    * =========================================
    * SHARED FUNCTION - Admin Vehicle Attribute
    * =========================================
    * 9. Base Flow Admin Vehicle Soft Delete Attribute Category
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminVehicleAttributeSoftDeleteCategory($categoryID)
    {
        $res = $this->delete($this->appConfig->restUrl
            . str_replace("{id}", $categoryID, $this->appConfig->adminVehicleAttributeSoftDeleteCategory));

        $res->assertStatus(302)->assertRedirect(route('admin.vehicle.attribute-setup.category.index'));
        $this->assertSoftDeleted('vehicle_categories', [
            'id' => $categoryID,
        ]);
    }



    /**
    * =========================================
    * SHARED FUNCTION - Admin Driver Level
    * =========================================
    * 10. Base Flow Admin Driver Create Level
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminDriverCreateLevel($req): String
    {
        $sequence = DB::table('user_levels')->where('user_type', 'driver')->count() + 1;
        $bodyRequest = [
            'sequence' => $sequence,
            'name' => $req->name,
            'reward_type' => $req->reward_type,
            'reward_amount' => $req->reward_amount,
            'minimum_ride_complete' => $req->minimum_ride_complete,
            'targeted_ride' => $req->targeted_ride,
            'targeted_ride_point' => $req->targeted_ride_point,
            'targeted_amount' => $req->targeted_amount,
            'targeted_amount_point' => $req->targeted_amount_point,
            'targeted_cancel' => $req->targeted_cancel,
            'targeted_cancel_point' => $req->targeted_cancel_point,
            'targeted_review' => $req->targeted_review,
            'targeted_review_point' => $req->targeted_review_point,
            'image' => $req->image,
        ];

        $response = $this->postJson($this->appConfig->restUrl
            . $this->appConfig->adminDriverLevelStore, $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('user_levels', [
            'name' => $bodyRequest['name'],
        ]);

        $driverLevel = DB::table('user_levels')->where('name', $bodyRequest['name'])->first();
        return $driverLevel->id;
    }



    /**
    * =========================================
    * SHARED FUNCTION - Admin Driver Management
    * =========================================
    * 11. Base Flow Admin Driver Create
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    protected function baseFlowAdminDriverCreate($req): String
    {
        // create driver level
        $driverLevelReq = (new UserLevelFactory())->createDriverLevelReq()->make();
        $this->baseFlowAdminDriverCreateLevel($driverLevelReq);

        // create driver information
        $bodyRequest = [
            'first_name' => $req->first_name,
            'last_name' => $req->last_name,
            'email' => $req->email,
            'identification_type' => $req->identification_type,
            'identification_number' => $req->identification_number,
            'phone' => $req->phone,
            'password' => $req->password,
            'confirm_password' => $req->password,
            'profile_image' => $req->profile_image,
        ];
        $response = $this->postJson($this->appConfig->restUrl
            . $this->appConfig->adminDriverStore, $bodyRequest);

        $response->assertStatus(302);
        $this->assertDatabaseHas('users', [
            'email' => $bodyRequest['email'],
        ]);

        $driver = DB::table('users')->where('email', $bodyRequest['email'])->first();
        return $driver->id;
    }
}
