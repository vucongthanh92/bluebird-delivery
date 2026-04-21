<?php

namespace Tests\Feature\Gateways;

use Database\Seeders\TestCreateCustomerAccountSeeder;
use Tests\TestCase;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateWithdrawMethodSeeder;

class PaymentConfigTest extends TestCase
{
    /**
     * ==========================================
     * PAYMENT CONFIG - GET
     * ==========================================
     * 01. Get payment config success
     * GET /api/v1/payment-config
     * ==========================================
     */
    public function test_get_payment_config_success_200(): void
    {
        // Step 1: prepare data for request to call get payment config API
        $res = $this->getJson($this->appConfig->restUrl . '/api/v1/payment-config');

        // Step 2: assert response
        $res->assertStatus(200)
            ->assertJsonStructure([
                'response_code',
                'message',
            ]);
    }
}
