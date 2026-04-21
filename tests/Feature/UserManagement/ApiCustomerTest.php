<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateZoneSeeder;
use Illuminate\Http\UploadedFile;

class ApiCustomerTest extends TestCase
{

    /** test API Customer Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 01. API Customer Auth Login Success
     * for flow driver login on CA app
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_auth_login_success()
    {
        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $seeder->createCustomer();

        // login with customer user
        // Step 1: init data customer level
        $customerInfo = $seeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Step 4: Check if user is authenticated
        $this->assertAuthenticated('api');
    }



    /** test API Customer Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 02. API Customer Get Info Success
     * for flow driver login on CA app
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_get_info_success()
    {
        // Step 1: init customer account and login
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step 1: init data customer level
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Step 2: get customer info
        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerGetInfo);

        // Step 3: assert response
        $response->assertStatus(200);
    }



    /** test API Customer Management
     * =========================================
     * API CUSTOMER
     * =========================================
     * 03. API Customer Update FCM Token Success
     * /api/customer/update/fcm-token
     * @param Request $request
     * @return token string
     * =========================================
     */
    public function test_api_customer_update_fcm_token_success()
    {
        // Step 1: init customer account and login
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step 1: init data customer level
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Step 2: prepare request body and send update FCM token request
        $bodyRequest = [
            "_method"   => "put",
            'fcm_token' => "fpw6XpJatUJ1ryy-nzuZ0G:APA91bEzo9Vgh7amfYEf0tsKweFyImG42wUtSelqGSjuWUt12U2XzUAqSnevydyT3cvEgaALXLj7Pf4VHaTohSVOt_8ojm0DH8nm9douQ4LCi47sdmlRvNQ",
        ];

        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerUpdateFcmToken, $bodyRequest);

        // Step 3: assert response
        $this->assertDatabaseHas('users', [
            'id' => $customerSeeder::$customerID,
        ]);

        return $response->json('data');
    }



    /** test API Customer Management
     * =============================================================
     * API CUSTOMER
     * =============================================================
     * 04. API Customer Get Config Geocode Success
     * /api/customer/config/geocode-api?lat=22.324206&lng=114.199237
     * @param Request $request
     * @return token string
     * =============================================================
     */
    public function test_api_customer_get_config_geocode_success()
    {
        // Step 1: init customer account and login
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step 1: init data customer level
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Step 2: prepare request and send get geocode API request
        $query = sprintf('?lat=%.6f&lng=%.6f', 22.522899053055, 114.07552714163);
        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerConfigGeoCode . $query);

        // Step 3: assert response
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'response_code',
            'message',
            'total_size',
            'limit',
            'offset',
            'data',
            'errors'
        ]);
    }



    /**
     * =========================================
     * API CUSTOMER
     * /api/customer/config/get-zone-id
     * =========================================
     * 05. API Customer Get Zone By ID Success
     * /api/customer/config/get-zone-id
     * Using mock repository
     * @param Request $request
     * @return JsonResponse
     * =========================================
     */
    public function test_api_customer_get_zone_by_id_success()
    {
        // Step 1: init customer account and login
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Step 1: init data customer level
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // Step 2: prepare data location for request to call get zone by ID API
        $testLat = 22.324206;
        $testLng = 114.199237;

        $query = sprintf('?lat=%.6f&lng=%.6f', $testLat, $testLng);
        $response = $this->withHeaders([
            'Authorization' => session('customer_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson(
            $this->appConfig->restUrl
                . $this->appConfig->apiCustomerGetZoneID
                . $query
        );

        // Step 3: assert response
        $response->assertStatus(200);
        $response->assertJson([
            'response_code' => 'default_200',
            'message' => 'Successfully loaded',
            'data' => [
                'id' => TestCreateZoneSeeder::$zoneID,
                'name' => TestCreateZoneSeeder::$zoneName,
            ],
        ]);
    }



    /**
     * =========================================
     * API CUSTOMER
     * /api/customer/update/profile
     * =========================================
     * 06. API Customer Update Profile Success
     * Check upload profile image with GCP storage
     * Using mock repository
     * @param Request $request
     * @return JsonResponse
     * =========================================
     */
    public function test_api_customer_update_profile_success_200()
    {
        // init data customer level
        $seeder = new TestCreateCustomerAccountSeeder();
        $seeder->createCustomer();

        // Step 1: init data customer level
        $customerInfo = $seeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // mock body request for update profile
        $profileImage = new UploadedFile(
            base_path('tests/Assets/profile_image.png'),
            'profile_image.png',
            'image/png',
            null,
            true
        );
        $bodyRequest = [
            '_method'           => 'put',
            'first_name'        => $this->faker->firstName(),
            'last_name'         => $this->faker->lastName(),
            'email'             => $this->faker->email(),
            'profile_image'     => $profileImage,
            'identity_images' => [$profileImage],
        ];

        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerUpdateProfile, $bodyRequest);

        // Assert the response
        $response->assertStatus(200);
        $response->assertJson([
            'response_code' => 'default_update_200',
            'message'       => 'Successfully updated',
        ]);
    }
}
