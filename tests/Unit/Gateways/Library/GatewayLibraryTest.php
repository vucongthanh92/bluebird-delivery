<?php

namespace Tests\Unit\Gateways\Library;

use Modules\Gateways\Library\Payer;
use Modules\Gateways\Library\Payment;
use Modules\Gateways\Library\Receiver;
use PHPUnit\Framework\TestCase;

class GatewayLibraryTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        $projectRoot = dirname(__DIR__, 4);
        if (!defined('PAYMENT_METHODS')) {
            require_once $projectRoot . '/Modules/Gateways/Library/Constant.php';
        }
        if (!defined('GATEWAYS_DEFAULT_204')) {
            require_once $projectRoot . '/Modules/Gateways/Library/Responses.php';
        }
    }

    public function test_payer_information_and_getters(): void
    {
        $payer = new Payer('John Doe', 'john@example.com', '0123456789', 'Dhaka');

        $this->assertSame('John Doe', $payer->getName());
        $this->assertSame('john@example.com', $payer->getEmail());
        $this->assertSame('0123456789', $payer->getPhone());
        $this->assertSame('Dhaka', $payer->getAddress());
        $this->assertSame([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '0123456789',
            'address' => 'Dhaka',
        ], $payer->information());
    }

    public function test_receiver_information_and_getters(): void
    {
        $receiver = new Receiver('Company', 'logo.png');

        $this->assertSame('Company', $receiver->getName());
        $this->assertSame('logo.png', $receiver->getImage());
        $this->assertSame([
            'name' => 'Company',
            'image' => 'logo.png',
        ], $receiver->information());
    }

    public function test_payment_getters_with_explicit_values(): void
    {
        $payment = new Payment(
            'hook_fn',
            'USD',
            'stripe',
            'web',
            'payer-1',
            'receiver-1',
            ['meta' => 'value'],
            99.5,
            'https://example.com/redirect',
            'trip',
            'trip-1'
        );

        $this->assertSame('hook_fn', $payment->getHook());
        $this->assertSame('USD', $payment->getCurrencyCode());
        $this->assertSame('stripe', $payment->getPaymentMethod());
        $this->assertSame('web', $payment->getPaymentPlatForm());
        $this->assertSame('payer-1', $payment->getPayerId());
        $this->assertSame('receiver-1', $payment->getReceiverId());
        $this->assertSame(['meta' => 'value'], $payment->getAdditionalData());
        $this->assertSame(99.5, $payment->getPaymentAmount());
        $this->assertSame('https://example.com/redirect', $payment->getExternalRedirectLink());
        $this->assertSame('trip', $payment->getAttribute());
        $this->assertSame('trip-1', $payment->getAttributeId());
    }

    public function test_payment_getters_with_defaults(): void
    {
        $payment = new Payment('hook_fn', 'USD', 'paypal', 'mobile');

        $this->assertNull($payment->getPayerId());
        $this->assertNull($payment->getReceiverId());
        $this->assertSame([], $payment->getAdditionalData());
        $this->assertSame(0, $payment->getPaymentAmount());
        $this->assertNull($payment->getExternalRedirectLink());
        $this->assertNull($payment->getAttribute());
        $this->assertNull($payment->getAttributeId());
    }

    public function test_gateway_response_constants_are_defined(): void
    {
        $this->assertTrue(defined('DEFAULT_200'));
        $this->assertTrue(defined('GATEWAYS_DEFAULT_204'));
        $this->assertTrue(defined('GATEWAYS_DEFAULT_400'));
        $this->assertTrue(defined('DEFAULT_UPDATE_200'));

        $this->assertSame('default_200', DEFAULT_200['response_code']);
        $this->assertSame('default_204', GATEWAYS_DEFAULT_204['response_code']);
        $this->assertSame('default_400', GATEWAYS_DEFAULT_400['response_code']);
        $this->assertSame('default_update_200', DEFAULT_UPDATE_200['response_code']);
    }

    public function test_gateway_constants_include_common_values(): void
    {
        $this->assertTrue(defined('PAYMENT_METHODS'));
        $this->assertTrue(defined('CURRENCIES'));
        $this->assertTrue(defined('COUNTRIES'));

        $methodKeys = array_column(PAYMENT_METHODS, 'key');
        $this->assertContains('stripe', $methodKeys);
        $this->assertContains('paypal', $methodKeys);
        $this->assertContains('paytm', $methodKeys);

        $currencyCodes = array_column(CURRENCIES, 'code');
        $this->assertContains('USD', $currencyCodes);
        $this->assertContains('EUR', $currencyCodes);

        $countryCodes = array_column(COUNTRIES, 'code');
        $this->assertContains('US', $countryCodes);
        $this->assertContains('BD', $countryCodes);
    }
}
