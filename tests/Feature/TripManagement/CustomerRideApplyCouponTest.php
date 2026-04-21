<?php

namespace Tests\Feature\TripManagement;

use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestTripFaresSeeder;
use Database\Seeders\TestCreateCouponSetupSeeder;

class CustomerRideApplyCouponTest extends TestCase
{
    /** test API Trip Management
     * ==========================================================
     * API CustomerRideApplyCouponTest
     * ==========================================================
     * 1.1 API Test apply coupon success
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_ride_apply_coupon_success()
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

        // call API to apply coupon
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

        // verify response
        $response->assertStatus(200)
            ->assertJson([
                'response_code' => 'default_200',
                'message' => 'Successfully loaded',
            ])
            ->assertJsonStructure([
                'response_code',
                'message',
                'data'
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerRideApplyCouponTest
     * ==========================================================
     * 1.2 API Test apply coupon unauthorized
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_ride_apply_coupon_unauthorized()
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // miss login by customer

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
            'customer_id' => $customerSeeder::$customerID,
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

        // call API to apply coupon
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

        // verify response
        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ])
            ->assertJsonStructure([
                'message',
            ]);
    }



    /** test API Trip Management
     * ==========================================================
     * API CustomerRideApplyCouponTest
     * ==========================================================
     * 1.3 API Test apply invalid coupon code
     * @param Request $request
     * @return token string
     * ==========================================================
     */
    public function test_api_customer_ride_apply_invalid_coupon_code()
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

        // call API to apply coupon
        $response = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'Accept'         => 'application/json',
            'X-Localization' => 'en',
            'Content-Type'   => 'application/json',
            'zoneId'         => $this->variables->zoneID,
        ])->putJson($this->appConfig->restUrl . $this->appConfig->apiCustomerRideApplyCoupon, [
            'trip_request_id' => $tripRequestSeeder::$tripRequestId,
            'coupon_code' => "invalidcode123",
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
