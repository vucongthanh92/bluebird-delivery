<?php

namespace Tests\Unit\Gateways\Controllers\Api\V1;

use Tests\TestCase;
use Mockery;
use Modules\Gateways\Http\Controllers\Api\V1\PaymentConfigController;
use Modules\Gateways\Entities\Setting;
use Illuminate\Database\Eloquent\Builder;

class PaymentConfigControllerTest extends TestCase
{
    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaymentConfigController
     * ==========================================
     * 01. Testing payment config get method
     * ==========================================
     */
    public function test_payment_config_get_returns_response()
    {
        $builder = Mockery::mock(Builder::class);
        $builder->shouldReceive('get')->once()->andReturn(collect([['key_name' => 'paypal']]));

        $setting = Mockery::mock(Setting::class);
        $setting->shouldReceive('whereIn')->once()->andReturn($builder);

        $controller = new PaymentConfigController($setting);
        $response = $controller->payment_config_get();

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaymentConfigController
     * ==========================================
     * 02. Testing payment config get method with empty result
     * ==========================================
     */
    public function test_payment_config_get()
    {
        $builder = Mockery::mock(Builder::class);
        $builder->shouldReceive('get')->once()->andReturn(collect([]));

        $setting = Mockery::mock(Setting::class);
        $setting->shouldReceive('whereIn')->once()->andReturn($builder);

        $controller = new PaymentConfigController($setting);

        $response = $controller->payment_config_get();
        $this->assertEquals(200, $response->getStatusCode());
    }
}
