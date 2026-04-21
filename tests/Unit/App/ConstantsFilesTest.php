<?php

namespace Tests\Unit\App;

use PHPUnit\Framework\TestCase;

class ConstantsFilesTest extends TestCase
{
    public function test_business_setting_type_constants_are_defined(): void
    {
        $this->assertTrue(defined('BUSINESS_INFORMATION'));
        $this->assertTrue(defined('LANGUAGE_SETTINGS'));
        $this->assertSame('business_information', BUSINESS_INFORMATION);
    }

    public function test_gateways_constant_file_constants_are_defined(): void
    {
        $this->assertTrue(defined('PAYMENT_METHODS'));
        $this->assertTrue(defined('CURRENCIES'));
        $this->assertTrue(defined('COUNTRIES'));
        $this->assertIsArray(PAYMENT_METHODS);
        $this->assertIsArray(CURRENCIES);
        $this->assertIsArray(COUNTRIES);
    }

    public function test_gateways_responses_constants_are_defined(): void
    {
        if (!defined('DEFAULT_200')) {
            require_once dirname(__DIR__, 3) . '/Modules/Gateways/Library/Responses.php';
        }

        $this->assertTrue(defined('DEFAULT_200'));
        $this->assertTrue(defined('GATEWAYS_DEFAULT_204'));
        $this->assertTrue(defined('GATEWAYS_DEFAULT_400'));
        $this->assertTrue(defined('DEFAULT_404'));
        $this->assertTrue(defined('DEFAULT_UPDATE_200'));
        $this->assertSame('default_200', DEFAULT_200['response_code']);
    }
}
