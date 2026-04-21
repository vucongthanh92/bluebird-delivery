<?php

namespace Tests\Unit\Gateways\Traits;

use Tests\TestCase;
use Modules\Gateways\Entities\PaymentRequest;

class HasUuidTraitTest extends TestCase
{
    public function test_has_uuid_sets_key_type_and_incrementing(): void
    {
        $model = new PaymentRequest();
        $this->assertSame('string', $model->getKeyType());
        $this->assertFalse($model->getIncrementing());
    }

    public function test_has_uuid_sets_id_on_create(): void
    {
        $payment = PaymentRequest::query()->create([
            'payer_id' => null,
            'receiver_id' => null,
            'payment_amount' => 10,
            'hook' => 'test',
            'currency_code' => 'USD',
            'payment_method' => 'stripe',
            'additional_data' => json_encode([]),
            'payer_information' => json_encode([]),
            'receiver_information' => json_encode([]),
        ]);

        $this->assertNotNull($payment->id);
    }
}
