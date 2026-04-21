<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\LiqPayController;
use Illuminate\Http\JsonResponse;

class LiqPayControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment): LiqPayController
    {
        return new class($payment) extends LiqPayController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return null;
            }
            public function responseFormatter($c, $d = null, $e = []): array
            {
                return [];
            }
            public function paymentResponse($p, $f): JsonResponse
            {
                return response()->json([], 200);
            }
        };
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - LiqPayController
     * ==========================================
     * 01. Testing validation error in index method
     * ==========================================
     */
    public function test_payment_not_found()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment);

        $response = $controller->payment(Request::create('/', 'POST', ['payment_id' => '11111111-1111-1111-1111-111111111111']));
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_callback_success_returns_json()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('update')->andReturnTrue();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment);

        $request = Request::create('/', 'POST', [
            'payment_id' => 'pid',
            'status' => 'success',
            'transaction_id' => 'trx',
        ]);
        $response = $controller->callback($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_callback_fail_returns_json()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment);

        $request = Request::create('/', 'POST', [
            'payment_id' => 'pid',
            'status' => 'failed',
        ]);
        $response = $controller->callback($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
