<?php

namespace Tests\Feature\BusinessManagement;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use Modules\BusinessManagement\Entities\BusinessSetting;
use Illuminate\Foundation\Testing\WithFaker;
use Database\Seeders\TestBusinessSettingSeeder;

class ApiConfigEndpointsTest extends TestCase
{
    use WithFaker;

    /**
     * Test retrieving cancellation reasons for customers.
     * Endpoint: GET /api/customer/config/cancellation-reason-list
     */
    public function test_customer_get_cancellation_reason_list()
    {
        // Arrange: Create active cancellation reasons
        $businessSettingSeeder = new TestBusinessSettingSeeder();
        $reason = $businessSettingSeeder->initDataCancellationReason([
            'title' => 'Test Cancellation Reason',
            'cancellation_type' => 'accepted_ride',
            'user_type' => 'customer',
            'is_active' => 1,
        ]);

        // Act
        $response = $this->getJson('/api/customer/config/cancellation-reason-list');

        // Assert
        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data'
            ]);
    }


    /**
     * Test retrieving active payment methods.
     * Endpoint: GET /api/customer/config/get-payment-methods
     */
    public function test_customer_get_payment_methods()
    {
        // Arrange: Create a payment method setting
        BusinessSetting::create([
            'key_name' => 'cash',
            'settings_type' => 'payment_config',
            'value' => 'cash',
            'additional_data' => json_encode([
                'gateway_title' => 'Cash Payment',
                'gateway_image' => 'cash.png'
            ]),
            'is_active' => 1
        ]);

        $businessSeeder = new TestBusinessSettingSeeder();
        $businessSeeder->initBusinessSetting([
            'key_name' => 'cash',
            'value' => 'cash',
            'settings_type' => 'payment_config',
        ]);

        // Act
        $response = $this->getJson('/api/customer/config/get-payment-methods');

        // Assert
        $response->assertStatus(200);
    }


    /**
     * Test retrieving a static page (e.g., about_us).
     * Endpoint: GET /api/customer/pages/{page_name}
     */
    public function test_customer_get_pages()
    {
        // Arrange
        BusinessSetting::create([
            'key_name' => 'about_us',
            'settings_type' => 'pages_settings',
            'value' => '<div>About Us Content</div>'
        ]);

        // Act
        $response = $this->getJson('/api/customer/pages/about_us');

        // Assert
        $response->assertStatus(200)
            ->assertJsonFragment(['value' => '<div>About Us Content</div>']);
    }


    /**
     * Test Autocomplete API proxy.
     * Endpoint: GET /api/customer/config/place-api-autocomplete
     */
    public function test_customer_place_api_autocomplete()
    {
        // Arrange
        Http::fake([
            'maps.googleapis.com/*' => Http::response(['predictions' => [
                ['description' => 'Test Place, City']
            ]], 200),
        ]);

        // Act
        $response = $this->getJson('/api/customer/config/place-api-autocomplete?search_text=Test Place');

        // Assert
        $response->assertStatus(200)
            ->assertJsonFragment(['description' => 'Test Place, City']);
    }

    /**
     * Test Distance Matrix API proxy.
     * Endpoint: GET /api/customer/config/distance-api
     */
    public function test_customer_distance_api()
    {
        // Arrange
        Http::fake([
            'maps.googleapis.com/*' => Http::response(['rows' => []], 200),
        ]);

        // Act
        $response = $this->getJson('/api/customer/config/distance-api?origin_lat=10&origin_lng=10&destination_lat=20&destination_lng=20&mode=driving');

        // Assert
        $response->assertStatus(200);
    }
}
