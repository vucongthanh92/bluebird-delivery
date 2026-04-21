<?php

namespace Tests\Feature\ReviewModule;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestCreateReviewSeeder;
use Illuminate\Support\Facades\DB;

class CustomerReviewTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER REVIEW - LIST
     * ==========================================
     * 01. Customer get review list success
     * GET /api/customer/review/list
     * ==========================================
     */
    public function test_customer_review_list_success_200(): void
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'current_status' => ONGOING,
            'type' => 'ride_request',
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // Create review for customer
        $reviewSeeder = new TestCreateReviewSeeder();
        $reviewSeeder->initDataForReview([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'given_by'        => $driverSeeder::$driverID,
            'received_by'     => $customerSeeder::$customerID,
            'trip_type'       => 'ride_request',
            'rating'          => 5,
            'feedback'        => 'Great customer!',
            'is_saved'        => false,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->getJson($this->appConfig->restUrl . '/api/customer/review/list', [
            'limit'  => 10,
            'offset' => 1,
        ]);

        // assert
        $res->assertStatus(200)->assertJsonStructure([
            'response_code',
            'message',
            'data',
        ]);
    }


    /**
     * 02. Customer get review list with is_saved filter
     */
    public function test_customer_review_list_with_saved_filter_200(): void
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'current_status' => ONGOING,
            'type' => 'ride_request',
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // Create review for customer
        $reviewSeeder = new TestCreateReviewSeeder();
        $reviewSeeder->initDataForReview([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'given_by'        => $driverSeeder::$driverID,
            'received_by'     => $customerSeeder::$customerID,
            'trip_type'       => 'ride_request',
            'rating'          => 5,
            'feedback'        => 'Great customer!',
            'is_saved'        => false,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->getJson($this->appConfig->restUrl . '/api/customer/review/list', [
            'limit'  => 10,
            'offset' => 1,
            'is_saved' => true,
        ]);

        // assert
        $res->assertStatus(200)->assertJsonStructure([
            'response_code',
            'message',
            'data',
        ]);
    }



    /**
     * ==========================================
     * CUSTOMER REVIEW - STORE
     * ==========================================
     * 03. Customer store review success
     * POST /api/customer/review/store
     * ==========================================
     */
    public function test_customer_review_store_success_200(): void
    {
        // Enable customer review in business settings
        DB::table('business_settings')->insert([
            'id'            => \Ramsey\Uuid\Uuid::uuid4(),
            'key_name'     => 'customer_review',
            'value'        => json_encode(1),
            'settings_type' => 'customer_settings',
        ]);

        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'current_status' => ONGOING,
            'type' => 'ride_request',
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->postJson($this->appConfig->restUrl . '/api/customer/review/store', [
            'ride_request_id' => $tripRequestSeeder::$tripRequestId,
            'rating'          => 5,
            'comment'         => 'Great driver!',
        ]);

        // assert
        $res->assertStatus(200);
        $this->assertDatabaseHas('reviews', [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'received_by'     => $driverSeeder::$driverID,
        ]);
    }


    /**
     * ==========================================
     * CUSTOMER REVIEW - CHECK SUBMISSION
     * ==========================================
     * 07. Customer check review submission success
     * PUT /api/customer/review/check-submission
     * ==========================================
     */
    public function test_customer_review_check_submission_success_200(): void
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'current_status' => ONGOING,
            'type' => 'ride_request',
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // Create review for customer
        $reviewSeeder = new TestCreateReviewSeeder();
        $reviewSeeder->initDataForReview([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'given_by'        => $driverSeeder::$driverID,
            'received_by'     => $customerSeeder::$customerID,
            'trip_type'       => 'ride_request',
            'rating'          => 5,
            'feedback'        => 'Great customer!',
            'is_saved'        => false,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->putJson($this->appConfig->restUrl . '/api/customer/review/check-submission', [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
        ]);

        $res->assertStatus(200);
    }


    /**
     * 08. Customer check review submission missing trip_request_id
     */
    public function test_customer_review_check_submission_missing_trip_id_400(): void
    {
        // init data customer level
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // login with driver user
        $this->actingAs($customerInfo, 'api');

        // init data driver level
        $driverSeeder = new TestCreateDriverAccountSeeder();
        $driverSeeder->initDriverData([
            'testcase_key' => '',
        ]);
        $driverSeeder->initDriverVehicle();
        $driverSeeder->initDriverLastLocation([
            'latitude'  => "22.324206",
            'longitude' => "114.199237",
            'zone_id'   => $this->variables->zoneID,
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // create trip request data
        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'estimated_distance' => 3.77,
            'driver_id' => $driverSeeder::$driverID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'current_status' => ONGOING,
            'type' => 'ride_request',
        ]);

        $tripRequestSeeder->initFareBidding([
            'driver_id' => $driverSeeder::$driverID,
        ]);

        // Create review for customer
        $reviewSeeder = new TestCreateReviewSeeder();
        $reviewSeeder->initDataForReview([
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'given_by'        => $driverSeeder::$driverID,
            'received_by'     => $customerSeeder::$customerID,
            'trip_type'       => 'ride_request',
            'rating'          => 5,
            'feedback'        => 'Great customer!',
            'is_saved'        => false,
        ]);

        // call API
        $res = $this->withHeaders([
            'Accept' => 'application/json',
            'zoneId' => $this->variables->zoneID,
            'Authorization'  => session('customer_token'),
        ])->putJson($this->appConfig->restUrl . '/api/customer/review/check-submission', []);

        $res->assertStatus(400);
    }
}
