<?php

namespace Tests\Unit\Gateways;

use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Entities\Setting;
use PHPUnit\Framework\TestCase;

class GatewayEntityTest extends TestCase
{
    public function test_payment_request_fillable_attributes_exist(): void
    {
        $model = new PaymentRequest();
        $fillable = $model->getFillable();

        $this->assertContains('payer_id', $fillable);
        $this->assertContains('receiver_id', $fillable);
        $this->assertContains('payment_amount', $fillable);
        $this->assertContains('gateway_callback_url', $fillable);
        $this->assertContains('hook', $fillable);
        $this->assertContains('transaction_id', $fillable);
        $this->assertContains('currency_code', $fillable);
        $this->assertContains('payment_method', $fillable);
        $this->assertContains('additional_data', $fillable);
        $this->assertContains('is_paid', $fillable);
        $this->assertContains('payer_information', $fillable);
        $this->assertContains('external_redirect_link', $fillable);
        $this->assertContains('receiver_information', $fillable);
        $this->assertContains('attribute_id', $fillable);
        $this->assertContains('attribute', $fillable);
        $this->assertContains('payment_platform', $fillable);
    }

    public function test_setting_casts_are_applied(): void
    {
        $model = new Setting();

        $model->live_values = ['client_id' => 'abc'];
        $model->test_values = ['client_id' => 'test_abc'];
        $model->is_active = '1';

        $this->assertIsArray($model->live_values);
        $this->assertIsArray($model->test_values);
        $this->assertIsInt($model->is_active);
        $this->assertSame(1, $model->is_active);
    }

    public function test_setting_scope_settings_type_adds_where_clause(): void
    {
        $query = new class {
            public array $captured = [];

            public function where($column, $value): self
            {
                $this->captured[] = [$column, $value];
                return $this;
            }
        };

        (new Setting())->scopeSettingsType($query, 'payment_config');

        $this->assertSame([['settings_type', 'payment_config']], $query->captured);
    }
}
