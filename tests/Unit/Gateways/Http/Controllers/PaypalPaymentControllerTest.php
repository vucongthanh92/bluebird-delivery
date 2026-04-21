<?php

namespace Tests\Unit\Gateways\Controllers;

require_once __DIR__ . '/../../../../Helpers/GatewaysCurlFunctionsMock.php';

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\PaypalPaymentController;
use Illuminate\Http\JsonResponse;

class PaypalPaymentControllerTest extends TestCase
{
    // Helper method to create a controller instance with mocked dependencies
    private function prepareMockController(PaymentRequest $payment): PaypalPaymentController
    {
        return new class($payment) extends PaypalPaymentController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return (object) [
                    'mode' => 'test',
                    'test_values' => json_encode([
                        'client_id' => 'test-client-id',
                        'client_secret' => 'test-client-secret',
                    ]),
                    'live_values' => null,
                ];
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
            public function token(): string
            {
                return json_encode(['access_token' => 'token']);
            }
        };
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaypalPaymentController
     * ==========================================
     * 01. Testing validation error in index method
     * ==========================================
     */
    public function test_payment_validation_error()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $controller = $this->prepareMockController($payment);

        $response = $controller->payment(Request::create('/', 'POST', []));
        $this->assertEquals(400, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaypalPaymentController
     * ==========================================
     * 02. Testing payment not found returns 200
     * ==========================================
     */
    public function test_payment_not_found()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->prepareMockController($payment);

        $response = $controller->payment(Request::create('/', 'POST', ['payment_id' => '11111111-1111-1111-1111-111111111111']));
        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaypalPaymentController
     * ==========================================
     * 03. Testing cancel returns response
     * ==========================================
     */
    public function test_cancel_returns_response()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->prepareMockController($payment);
        $response = $controller->cancel(Request::create('/', 'GET', ['payment_id' => '11111111-1111-1111-1111-111111111111']));

        $this->assertEquals(200, $response->getStatusCode());
    }

    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaypalPaymentController
     * ==========================================
     * 04. Testing success method with payment not found returns 200
     * ==========================================
     */
    public function test_success_fail_path()
    {
        $GLOBALS['__curl_mock_response'] = json_encode([
            'status' => 'FAILED',
            'id' => 'mocked-transaction-id',
        ]);

        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->prepareMockController($payment);
        $resp = $controller->success(Request::create('/', 'GET', ['payment_id' => '11111111-1111-1111-1111-111111111111', 'token' => 'x']));
        $this->assertEquals(200, $resp->getStatusCode());

        $GLOBALS['__curl_mock_response'] = '';
    }
}
