<?php

namespace Tests\Unit\Gateways\Traits;

use Tests\TestCase;
use Modules\Gateways\Traits\SmsGateway;

class SmsGatewayTraitTest extends TestCase
{
    private function makeGateway(array $configMap): object
    {
        return new class($configMap) {
            use SmsGateway;
            public static array $config = [];

            public function __construct(array $config)
            {
                self::$config = $config;
            }

            public static function get_settings($name)
            {
                return self::$config[$name] ?? null;
            }

            public static function twilio($receiver, $otp): string
            {
                return 'twilio';
            }

            public static function nexmo($receiver, $otp): string
            {
                return 'nexmo';
            }

            public static function two_factor($receiver, $otp): string
            {
                return 'two_factor';
            }
        };
    }

    public function test_send_uses_twilio_when_enabled(): void
    {
        $gateway = $this->makeGateway([
            'twilio' => ['status' => 1],
        ]);

        $result = $gateway::send('+10000000000', '1234');

        $this->assertSame('twilio', $result);
    }

    public function test_send_uses_next_enabled_gateway(): void
    {
        $gateway = $this->makeGateway([
            'twilio' => ['status' => 0],
            'nexmo' => ['status' => 1],
        ]);

        $result = $gateway::send('+10000000000', '1234');

        $this->assertSame('nexmo', $result);
    }

    public function test_send_returns_not_found_when_none_enabled(): void
    {
        $gateway = $this->makeGateway([
            'twilio' => ['status' => 0],
            'nexmo' => ['status' => 0],
            '2factor' => ['status' => 0],
        ]);

        $result = $gateway::send('+10000000000', '1234');

        $this->assertSame('not_found', $result);
    }
}
