<?php

namespace Tests\Feature\UserManagement;

use Database\Seeders\TestCreateCustomerAccountSeeder;
use Tests\TestCase;
use Database\Factories\UserFactory;
use Database\Seeders\TestCreateDriverAccountSeeder;

class CustomerAddressTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER ADDRESS - GET ALL
     * ==========================================
     * 01. Customer get all addresses success
     * GET /api/customer/address/all-address
     * ==========================================
     */
    public function test_customer_get_all_addresses_success_200(): void
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $customerSeeder->initCustomerAddress([
            'user_id' => $customerSeeder::$customerID,
            'zone_id' => $this->variables->zoneID,
            'latitude' => 22.3193,
            'longitude' => 114.1694,
            'city' => 'Hong Kong',
            'street' => 'Queens Road Central',
            'house' => '123',
            'zip_code' => '00000',
            'country' => 'HK',
            'contact_person_name' => 'John Doe',
            'contact_person_phone' => '12345678',
            'address' => '123 Queens Road Central, Hong Kong',
            'address_label' => 'Home',
        ]);

        // Arrange: Authenticate customer
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        // Act
        $res = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->getJson($this->appConfig->restUrl . '/api/customer/address/all-address' . '?limit=10&offset=1');

        // Assert
        $res->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message' => "Successfully loaded",
        ]);
    }



    /**
     * ==========================================
     * CUSTOMER ADDRESS - STORE
     * ==========================================
     * 02. Customer add address success
     * POST /api/customer/address/add
     * ==========================================
     */
    public function test_customer_add_address_success_200(): void
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        $res = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->postJson($this->appConfig->restUrl . '/api/customer/address/add', [
            'address'      => '123 Test Street',
            'address_label' => 'Home',
            'address_type' => 'home',
            'latitude'     => 22.324205,
            'longitude'    => 114.1992367,
        ]);

        // Assert
        $res->assertStatus(200)->assertJson([
            'response_code' => "default_store_200",
            'message' => "Successfully added",
        ]);
    }


    /**
     * ==========================================
     * CUSTOMER ADDRESS - UPDATE
     * ==========================================
     * 03. Customer update address success
     * PUT /api/customer/address/update
     * ==========================================
     */
    public function test_customer_update_address_success_200(): void
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Arrange: Authenticate customer
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        $addressID = $customerSeeder->initCustomerAddress([
            'user_id' => $customerSeeder::$customerID,
            'zone_id' => $this->variables->zoneID,
            'latitude' => 22.3193,
            'longitude' => 114.1694,
            'city' => 'Hong Kong',
            'street' => 'Queens Road Central',
            'house' => '123',
            'zip_code' => '00000',
            'country' => 'HK',
            'contact_person_name' => 'John Doe',
            'contact_person_phone' => '12345678',
            'address' => '123 Queens Road Central, Hong Kong',
            'address_label' => 'Home',
        ]);

        // call API
        $res = $this->withHeaders([
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->putJson($this->appConfig->restUrl . '/api/customer/address/update', [
            'id'        => $addressID,
            'address'   => 'Updated Address',
            'address_label' => 'Office',
            'latitude' => 22.3193,
            'longitude' => 114.1694,
        ]);

        // Assert
        $res->assertStatus(200)->assertJson([
            'response_code' => "default_update_200",
            'message' => "Successfully updated",
        ]);
    }


     /**
     * ==========================================
     * CUSTOMER ADDRESS - DELETE
     * ==========================================
     * 04. Customer delete address success
     * DELETE /api/customer/address/delete
     * ==========================================
     */
    public function test_customer_delete_address_success_200(): void
    {
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // Arrange: Authenticate customer
        $customerInfo = $customerSeeder->getCustomerInfo([]);
        $this->actingAs($customerInfo, 'api');

        $addressID = $customerSeeder->initCustomerAddress([
            'user_id' => $customerSeeder::$customerID,
            'zone_id' => $this->variables->zoneID,
            'latitude' => 22.3193,
            'longitude' => 114.1694,
            'city' => 'Hong Kong',
            'street' => 'Queens Road Central',
            'house' => '123',
            'zip_code' => '00000',
            'country' => 'HK',
            'contact_person_name' => 'John Doe',
            'contact_person_phone' => '12345678',
            'address' => '123 Queens Road Central, Hong Kong',
            'address_label' => 'Home',
        ]);

        // call API
        $res = $this->withHeaders([
            'Authorization'  => session('customer_token'),
            'zoneId' => $this->variables->zoneID,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json',
            'X-Localization' => 'en',
        ])->deleteJson($this->appConfig->restUrl . '/api/customer/address/delete', [
            'address_id' => $addressID,
        ]);

        // Assert
        $res->assertStatus(200);
    }
}
