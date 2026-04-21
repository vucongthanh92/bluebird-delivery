<?php

namespace Tests\Unit\Gateways\Traits;

use Tests\TestCase;
use InvalidArgumentException;
use Modules\Gateways\Traits\Payment;
use Modules\Gateways\Entities\PaymentRequest;

class PaymentTraitTest extends TestCase
{
    private function makeGateway(): object
    {
        return new class {
            use Payment;
        };
    }

    private function makePayer(): object
    {
        return new class {
            public function information(): array
            {
                return ['name' => 'payer'];
            }
        };
    }

    private function makeReceiver(): object
    {
        return new class {
            public function information(): array
            {
                return ['name' => 'receiver'];
            }
        };
    }

    private function makePaymentInfo(array $overrides = []): object
    {
        $data = array_merge([
            'payment_amount' => 10,
            'hook' => 'test',
            'payer_id' => 'payer-id',
            'receiver_id' => 'receiver-id',
            'currency_code' => 'USD',
            'payment_method' => 'stripe',
            'additional_data' => [],
            'external_redirect_link' => null,
            'attribute' => null,
            'attribute_id' => null,
            'payment_platform' => 'web',
        ], $overrides);

        return new class($data) {
            public function __construct(private array $data) {}
            public function getPaymentAmount() { return $this->data['payment_amount']; }
            public function getHook() { return $this->data['hook']; }
            public function getPayerId() { return $this->data['payer_id']; }
            public function getReceiverId() { return $this->data['receiver_id']; }
            public function getCurrencyCode() { return $this->data['currency_code']; }
            public function getPaymentMethod() { return $this->data['payment_method']; }
            public function getAdditionalData() { return $this->data['additional_data']; }
            public function getExternalRedirectLink() { return $this->data['external_redirect_link']; }
            public function getAttribute() { return $this->data['attribute']; }
            public function getAttributeId() { return $this->data['attribute_id']; }
            public function getPaymentPlatForm() { return $this->data['payment_platform']; }
        };
    }

    public function test_generate_link_throws_on_zero_amount(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $gateway = $this->makeGateway();
        $gateway->generate_link($this->makePayer(), $this->makePaymentInfo([
            'payment_amount' => 0,
        ]), $this->makeReceiver());
    }

    public function test_generate_link_throws_on_invalid_currency(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $gateway = $this->makeGateway();
        $gateway->generate_link($this->makePayer(), $this->makePaymentInfo([
            'currency_code' => 'XXX',
        ]), $this->makeReceiver());
    }

    public function test_generate_link_throws_on_invalid_gateway(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $gateway = $this->makeGateway();
        $gateway->generate_link($this->makePayer(), $this->makePaymentInfo([
            'payment_method' => 'invalid_gateway',
        ]), $this->makeReceiver());
    }

    public function test_generate_link_throws_on_invalid_additional_data(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $gateway = $this->makeGateway();
        $gateway->generate_link($this->makePayer(), $this->makePaymentInfo([
            'additional_data' => 'not_array',
        ]), $this->makeReceiver());
    }

    public function test_generate_link_creates_payment_and_returns_url(): void
    {
        $gateway = $this->makeGateway();
        $link = $gateway->generate_link($this->makePayer(), $this->makePaymentInfo([
            'payment_method' => 'stripe',
        ]), $this->makeReceiver());

        $this->assertNotFalse($link);
        $this->assertDatabaseCount('payment_requests', 1);
        $this->assertInstanceOf(PaymentRequest::class, PaymentRequest::query()->first());
    }
}
