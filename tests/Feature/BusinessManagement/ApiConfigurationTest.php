<?php

namespace Tests\Feature\BusinessManagement;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ApiConfigurationTest extends TestCase
{
    /**
     * ============================================
     * API Business Management Configuration Test
     * ============================================
     * 01. API Customer Configuration
     * /api/customer/configuration
     * @param Request $request
     * @return JsonResponse
     * =========================================
     */
    public function test_api_customer_get_configuration_success_200(): void
    {
        $response = $this->withHeaders([
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiCustomerConfiguration);

        $response->assertStatus(200)->assertJson([
            'image_base_url' => [
                'profile_image_driver' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['driver_profile'],
                'vehicle_category' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['vehicle_category'],
                'profile_image' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['customer_profile'],
                'identity_image' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['customer_identity'],
                'documents' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['customer_document'],
            ],
        ]);
    }



    /**
     * ============================================
     * API Business Management Configuration Test
     * ============================================
     * 02. API Driver Configuration
     * /api/driver/configuration
     * @param Request $request
     * @return JsonResponse
     * =========================================
     */
    public function test_api_driver_get_configuration_success_200(): void
    {
        $response = $this->withHeaders([
            'Content-Type' => 'application/json',
        ])->getJson($this->appConfig->restUrl . $this->appConfig->apiDriverConfiguration);

        $response->assertStatus(200)->assertJson([
            'image_base_url' => [
                'profile_image_customer' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['customer_profile'],
                'vehicle_category' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['vehicle_category'],
                'profile_image' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['driver_profile'],
                'identity_image' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['driver_identity'],
                'documents' => config('filesystems.disks.gcs.url') . config('filesystems.disks.gcs.bucket') . "/" . GCP_STORAGE_PATH['driver_document'],
            ],
        ]);
    }
}
