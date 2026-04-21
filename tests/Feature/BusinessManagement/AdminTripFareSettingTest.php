<?php

namespace Tests\Feature\BusinessManagement;

use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestBusinessSettingSeeder;

class AdminTripFareSettingTest extends TestCase
{
    /**
     * ==========================================
     * ADMIN TRIP FARE SETTING - STORE
     * ==========================================
     * 01. Admin store trip fare setting
     * POST /admin/business/setup/trip-fare/store
     * ==========================================
     */
    public function test_admin_store_trip_fare_setting_success_302(): void
    {
        // Prepare database with necessary business settings
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare body request data
        $bodyRequest = [
            'base_fare'        => 10.00,
            'per_km_fare'      => 2.00,
            'per_min_fare'     => 0.50,
            'minimum_fare'     => 5.00,
            'vehicle_category_id' => \Illuminate\Support\Str::uuid()->toString(),
        ];

        // Make the POST request to store trip fare setting
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/setup/trip-fare/store',
            $bodyRequest
        );

        // Assert the response status
        $response->assertStatus(302);
    }


    /**
     * ==========================================
     * ADMIN CANCELLATION REASON - STORE
     * ==========================================
     * 02. Admin store cancellation reason
     * POST /admin/business/setup/trip-fare/cancellation-reason/store
     * ==========================================
     */
    public function test_admin_store_cancellation_reason_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary business settings
        $bodyRequest = [
            'title'            => 'Driver is late',
            'cancellation_type'=> 'ongoing_ride',
            'user_type'        => 'customer',
            'is_active'        => 1,
        ];

        // Make the POST request to store cancellation reason
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/setup/trip-fare/cancellation-reason/store',
            $bodyRequest
        );

        // Assert the response status
        $response->assertStatus(302);
        $this->assertDatabaseHas('cancellation_reasons', [
            'title' => 'Driver is late',
        ]);
    }


    /**
     * 03. Admin get edit cancellation reason
     */
    public function test_admin_get_edit_cancellation_reason_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary cancellation reason
        $businessSettingSeeder = new TestBusinessSettingSeeder();
        $reason = $businessSettingSeeder->initDataCancellationReason([
            'title' => 'Test Cancellation Reason',
            'cancellation_type' => 'accepted_ride',
            'user_type' => 'customer',
            'is_active' => 1,
        ]);

        // Make the GET request to edit cancellation reason
        $response = $this->get(
            $this->appConfig->restUrl . '/admin/business/setup/trip-fare/cancellation-reason/edit/' . $reason->id
        );

        // Assert the response status
        $response->assertStatus(200);
    }


    /**
     * 04. Admin update cancellation reason
     */
    public function test_admin_update_cancellation_reason_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary cancellation reason
        $businessSettingSeeder = new TestBusinessSettingSeeder();
        $reason = $businessSettingSeeder->initDataCancellationReason([
            'title' => 'Test Cancellation Reason',
            'cancellation_type' => 'accepted_ride',
            'user_type' => 'customer',
            'is_active' => 1,
        ]);

        // Prepare body request data for update
        $bodyRequest = [
            'title' => 'Updated Title',
        ];

        // Make the POST request to update cancellation reason
        $response = $this->post(
            $this->appConfig->restUrl . '/admin/business/setup/trip-fare/cancellation-reason/update/' . $reason->id,
            $bodyRequest
        );

        // Assert the response status
        $response->assertStatus(302);
        $this->assertDatabaseHas('cancellation_reasons', [
            'id'    => $reason->id,
        ]);
    }


    /**
     * 05. Admin delete cancellation reason
     */
    public function test_admin_delete_cancellation_reason_success_302(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary cancellation reason
        $businessSettingSeeder = new TestBusinessSettingSeeder();
        $reason = $businessSettingSeeder->initDataCancellationReason([
            'title' => 'Test Cancellation Reason',
            'cancellation_type' => 'accepted_ride',
            'user_type' => 'customer',
            'is_active' => 1,
        ]);

        // Make the DELETE request to delete cancellation reason
        $response = $this->delete(
            $this->appConfig->restUrl . '/admin/business/setup/trip-fare/cancellation-reason/delete/' . $reason->id
        );

        // Assert the response status
        $response->assertStatus(302);
    }


    /**
     * 06. Admin update cancellation reason status
     */
    public function test_admin_update_cancellation_reason_status_success_200(): void
    {
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Prepare database with necessary cancellation reason
        $businessSettingSeeder = new TestBusinessSettingSeeder();
        $reason = $businessSettingSeeder->initDataCancellationReason([
            'title' => 'Test Cancellation Reason',
            'cancellation_type' => 'accepted_ride',
            'user_type' => 'customer',
            'is_active' => 1,
        ]);

        // Make the GET request to update cancellation reason status
        $response = $this->call(
            'GET',
            $this->appConfig->restUrl . '/admin/business/setup/trip-fare/cancellation-reason/status',
            [],
            [], // cookies
            [], // files
            [
                'HTTP_Accept' => 'application/json',
                'HTTP_X-Localization' => 'en',
                'HTTP_Content-Type' => 'application/json',
                'HTTP_zoneId' => $this->variables->zoneID,
            ],
            json_encode([
                'id' => $reason->id,
                'status' => 0,
            ])
        );

        // Assert the response status
        $response->assertStatus(200);
    }
}
