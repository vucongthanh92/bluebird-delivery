<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Http\Controllers\PaymentRecordController;
use Modules\BusinessManagement\Entities\BusinessSetting;
use Illuminate\Http\JsonResponse;

class PaymentRecordControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(BusinessSetting $businessSetting): PaymentRecordController
    {
        return new class($businessSetting) extends PaymentRecordController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return null;
            }
            public function responseFormatter($c, $d = null, $e = []): array
            {
                return [];
            }
            public function errorProcessor($v): array
            {
                return [];
            }
            public function paymentResponse($p, $f): JsonResponse
            {
                return response()->json([], 200);
            }
        };
    }

    public function test_payment_config_set_validation_error()
    {
        // Mock the BusinessSetting dependency
        $businessSetting = Mockery::mock(BusinessSetting::class);
        $businessSetting->shouldReceive('updateOrCreate')
            ->once()
            ->andReturnSelf();
        $controller = $this->makeController($businessSetting);

        // Create a request with missing required fields for PayPal gateway
        $request = Request::create('/', 'POST', [
            'gateway' => 'paypal',
            'mode' => 'test',
            'status' => '1',
            'client_id' => 'test',
            'client_secret' => 'test',

        ]);

        // Call the method and assert validation error
        $response = $controller->payment_config_set($request);

        // Assert that the response is a redirect (validation error)
        $this->assertEquals(302, $response->getStatusCode());
    }
}
