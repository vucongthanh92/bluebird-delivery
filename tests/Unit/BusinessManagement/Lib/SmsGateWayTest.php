<?php

namespace Tests\Unit\BusinessManagement;

use Tests\TestCase;
use Modules\BusinessManagement\Lib\SMSGateway;
use Database\Seeders\TestBusinessSettingSeeder;

class SMSGatewayTest extends TestCase
{
    public function test_build_payload_with_default_template(): void
    {
        // Initialize test data for Third Party SMS Configuration
        $value = [
            "gateway" => "twilio",
            "mode" => "test",
            "status" => "1",
            "sid" => null,
            "messaging_service_sid" => null,
            "token" => null,
            "from" => null,
            "otp_template" => null
        ];

        $configSeeder = new TestBusinessSettingSeeder();
        $configSeeder->initBusinessSetting([
            'key_name' => 'twilio',
            'value' => $value,
            'settings_type' => SMS_CONFIG,
        ]);

        // Test getSettings method
        $gateway = new SMSGateway();
        $payload = $gateway->getSettings("twilio");

        // Assert that the payload contains expected keys
        $this->assertArrayHasKey('gateway', $payload);
    }
}
