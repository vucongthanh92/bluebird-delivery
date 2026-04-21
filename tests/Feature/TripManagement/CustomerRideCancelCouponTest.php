<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;
use Database\Seeders\TestCreateCouponSetupSeeder;

class CustomerRideCancelCouponTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerRideCancelCouponTest
     * ==========================================================
     * 1.1 API Test cancel coupon success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_ride_cancel_coupon_success()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverObj::$driverID,
        ]);

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'completed',
        ]);

        // init data for coupon code setup
        $couponObj = new TestCreateCouponSetupSeeder();
        $couponObj->initDefaultCouponSetup([]);

        // call API to apply coupon first
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideApplyCoupon, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'coupon_code' => $couponObj::$couponCode,
        ]);
        $response->assertStatus(200);

        // call API to cancel coupon after apply coupon
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideCancelCoupon, [
            '_method' => 'put',
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
        ]);

        // verify response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => "default_update_200",
                'message' => "Successfully updated",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerRideCancelCouponTest
     * ==========================================================
     * 1.2 API Test cancel coupon without add coupon
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_ride_cancel_coupon_without_add_coupon()
    {
        // Step 1: init data customer level
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerInfo = $customerSeeder->getCustomerInfo([]);

        // Arrange: Authenticate customer
        $this->actingAs($customerInfo, 'api');

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverObj::$driverID,
        ]);

        // init data for trip_fares
        $tripfaresObj = new TestTripFaresSeeder();
        $tripfaresObj->createTripFares([
            'zone_id'             => $this->variables->zoneID,
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerInfo->id,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => 'completed',
        ]);

        // init data for coupon code setup
        $couponObj = new TestCreateCouponSetupSeeder();
        $couponObj->initDefaultCouponSetup([]);

        // call API to cancel coupon after apply coupon
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->postJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideCancelCoupon, [
            '_method' => 'put',
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
        ]);

        // verify response
        $response->assertStatus(403)
            ->assertJson([
                'response_code' => "coupon_404",
                'message' => "Coupon not found or not applicable",
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }
}
