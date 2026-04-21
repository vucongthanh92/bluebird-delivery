<?php

namespace Tests\Feature\UserManagement;

use Tests\TestCase;
use Modules\UserManagement\Database\Factories\UserManagementFactory;
use Database\Factories\UserFactory;
use Illuminate\Support\Facades\Storage;
use Database\Seeders\TestCreateZoneSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTransactionSeeder;

use Illuminate\Http\UploadedFile;
use App\Models\User;


class ApiDriverTest extends TestCase
{
    /**
    * =========================================
    * API DRIVER
    * =========================================
    * 21. API Driver Get Info Success
    * for flow driver login on DA app
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_get_info_success()
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 2: get driver info
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverGetInfo);

        // Step 3: assert response
        $response->assertStatus(200);
    }



    /**
    * =========================================
    * API DRIVER
    * =========================================
    * 22. API Driver Store Live Location
    * for flow driver login on DA app
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_store_live_location_success(): void
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 2: prepare data for request to call store live location API
        $bodyReq = [
            "user_id" => $driverSeeder::$driverID,
            "type" => "driver",
            "latitude" => "10.822902199950137",
            "longitude" => "106.63102291524412",
            "zone_id" => $this->variables->zoneID,
        ];

        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson(
            $this->appConfig->restUrl . $this->appConfig->apiDriverStoreLiveLocation,
            $bodyReq,
        );

        // Step 3: assert response
        $response->assertStatus(200);
    }

    /**
    * =========================================
    * API DRIVER
    * /api/driver/update-online-status
    * =========================================
    * 23.1 API Driver Update Online Status Without Time Tracking
    * for flow driver DA turn on and turn off status driver detail
    * Driver test is created but dont have any data time tracking and time log
    * driver is not online
    * @param Request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_update_online_status_without_time_track_success(): void
    {
        // Step 1: prepare data for request to call update online status API
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => 'status_offline',
        ]);

        // Step 2: check field is_online = 0 and availability_status = unavailable
        $this->assertDatabaseHas('driver_details', [
            'user_id' => $driverSeeder::$driverID,
            'is_online' => '0',
            'availability_status' => 'unavailable',
        ]);

        // Step 3: login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 4: call update online status API
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverUpdateOnlineStatus);

        // Step 5: check response by conditions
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
        $response->assertJson([
            'response_code' => 'default_status_update_200',
            'message' => 'Successfully status updated',
        ]);
    }



    /**
    * =========================================
    * API DRIVER
    * /api/driver/update-online-status
    * =========================================
    * 23.2 API Driver Update Offline Status Without Time Tracking Success
    * for flow driver DA turn on and turn off status driver detail.
    * Current availability status is online and dont have any data time tracking and time log.
    * @param Request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_update_offline_status_after_turn_on_success(): void
    {
        // Step 1: prepare data for request to call update online status API
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => 'status_online',
        ]);

        // Step 2: check field is_online = 0 and availability_status = unavailable
        $this->assertDatabaseHas('driver_details', [
            'user_id' => $driverSeeder::$driverID,
            'is_online' => '1',
            'availability_status' => 'available',
        ]);

        // Step 3: login with driver user
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 4: call update online status API
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverUpdateOnlineStatus);

        // Step 5: check response by conditions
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
        $response->assertJson([
            'response_code' => 'default_status_update_200',
            'message' => 'Successfully status updated',
        ]);
    }



    /**
    * =========================================
    * API DRIVER CONFIG
    * /api/driver/config/get-zone-id
    * =========================================
    * 24. API Driver Get Zone By ID
    * for flow driver login on DA app
    * Using mock repository
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_get_zone_by_id_success()
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 2: prepare data location for request to call get zone by ID API
        $testLat = 22.324206;
        $testLng = 114.199237;

        $query = sprintf('?lat=%.6f&lng=%.6f', $testLat, $testLng);
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverGetZoneID . $query);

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
    * API DRIVER
    * =========================================
    * 25. API Driver Update Profile With Status 200
    * /api/driver/update/profile
    * with condition: status 200
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_update_profile_success_200()
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call update profile API
        Storage::fake('public');

        $driverReq = (new UserManagementFactory())->getUpdateDriverReqUnderLimit()->make();
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverUpdateProfile, [
            '_method'         => 'PUT',
            'first_name'      => $driverReq->first_name,
            'last_name'       => $driverReq->last_name,
            'email'           => $driverReq->email,
            'profile_image'   => $driverReq->profile_image,
            'identity_images' => [$driverReq->identity_image_1, $driverReq->identity_image_2],
        ]);

        // Step 3: assert response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_update_200',
                'message' => 'Successfully updated',
            ]);
    }

    /**
    * =========================================
    * API DRIVER
    * =========================================
    * 25. API Driver Update Profile With Status 403
    * /api/driver/update/profile
    * with condition: status 403 and profile image size > 5MB
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_update_profile_with_status_403()
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 2: prepare data for request to call update profile API
        Storage::fake('public');
        $driverReq = (new UserManagementFactory())->getUpdateDriverReqOverLimit()->make();
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
            'zoneId' => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverUpdateProfile, [
            '_method'         => 'PUT',
            'first_name'      => $driverReq->first_name,
            'last_name'       => $driverReq->last_name,
            'email'           => $driverReq->email,
            'profile_image'   => $driverReq->profile_image,
            'identity_images' => [$driverReq->identity_image_1, $driverReq->identity_image_2],
        ]);

        // Step 3: assert response
        $response->assertStatus(403)
            ->assertJson([
                'response_code' => 'default_400',
                'message' => 'Invalid or missing information',
                'errors' => [
                    [
                        'error_code' => 'profile_image',
                        'message' => 'Profile image exceeds the 5MB limit. Please upload a smaller one'
                    ]
                ]
            ]);
    }



    /**
    * =========================================
    * API DRIVER
    * =========================================
    * 26. API Driver Get Notification Success
    * /api/driver/notification-list?limit=10&offset=1
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_get_notification_success()
    {
        // Step 1: init driver account and login
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        // Step 2: Authenticate driver
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 3: prepare data for request to call get notification API
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverNotification . '?limit=10&offset=1');

        // Step 3: assert response
        $response->assertStatus(200);
        $response->assertJson([
            'response_code' => 'default_200',
            'message' => 'Successfully loaded',
            'limit' => 10,
            'offset' => 1,
        ]);
    }


    /**
    * ==============================================
    * API DRIVER
    * ==============================================
    * 28. API Driver Get Transaction List Success
    * /api/driver/transaction/list?limit=10&offset=1
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_get_transaction_list_success()
    {
        // Step 1: init driver account and login
        $paramsSetupData = array(
            'testcase_key' => '',
        );

        // Step 2: Authenticate driver
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);

        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // Step 2: prepare data for request to call get transaction list API
        // Note: this step is to ensure that the transaction is created in the database
        $trxSeeder = new TestCreateTransactionSeeder();
        $trxSeeder->initTransaction($driverSeeder::$driverID);

        // Step 3: call get transaction list API
        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverTransactionList . '?limit=10&offset=1');

        // Step 4: assert response
        $response->assertStatus(200);
        $this->assertDatabaseHas('transactions', [
            'id' => $trxSeeder::$trxID,
            'attribute' => "driver_earning",
            'user_id' => $driverSeeder::$driverID,
        ]);
        $response->assertJson([
            'response_code' => 'default_200',
            'message' => 'Successfully loaded',
            'limit' => 10,
            'offset' => 1,
            'data' => [
                [
                    'id' => $trxSeeder::$trxID,
                    'attribute' => "driver_earning",
                    'user_id' => $driverSeeder::$driverID,
                ]
            ],
        ]);
    }



    /**
    * =========================================
    * API DRIVER
    * =========================================
    * 29. API Driver Update Profile Success
    * /api/driver/update/profile
    * @param Request $request
    * @return JsonResponse
    * =========================================
    */
    public function test_api_driver_update_profile_cloud_storage_success_200()
    {
        // setup driver account for test DA
        $bodyLogin = $this->setupDriverAccountForTestDA();

        // login with driver user
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverInfo = $driverSeeder->getDriverInfo(['driver_id' => $driverSeeder::$driverID]);
        $this->actingAs($driverInfo, 'api');

        // mock body request for update profile
        $profileImage = new UploadedFile(
            base_path('tests/Assets/profile_image.png'),
            'profile_image.png', 'image/png', null, true);
        $bodyRequest = [
            '_method'           => 'put',
            'first_name'        => $this->faker->firstName(),
            'last_name'         => $this->faker->lastName(),
            'email'             => $this->faker->email(),
            'profile_image'     => $profileImage,
            'identity_images' => [$profileImage],
        ];

        $response = $this->withHeaders([
            'Authorization' => session('driver_token'),
            'Accept' => 'application/json',
            'X-Localization' => 'en',
            'Content-Type' => 'application/json',
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiDriverUpdateProfile, $bodyRequest);

        $response->assertStatus(200);
        $response->assertJson([
            'response_code' => 'default_update_200',
            'message'       => 'Successfully updated',
        ]);

        $driver = User::find($bodyLogin->driverID);
        $this->assertStringContainsString(config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket'), $driver->profile_image);
        foreach ($driver->identification_image as $identity) {
            $this->assertStringContainsString(config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket'), $identity);
        }
    }
}
