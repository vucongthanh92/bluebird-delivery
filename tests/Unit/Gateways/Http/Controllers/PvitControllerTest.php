<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\PvitController;
use Illuminate\Http\JsonResponse;

class PvitControllerTest extends TestCase
{
    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment): PvitController
    {
        return new class($payment) extends PvitController {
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


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PvitController
     * ==========================================
     * 01. Testing validation error in payment method
     * ==========================================
     */
    public function test_payment_validation_error()
    {
        $controller = $this->makeController(Mockery::mock(PaymentRequest::class));

        $response = $controller->payment(Request::create('/', 'POST', []));
        $this->assertEquals(400, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PvitController
     * ==========================================
     * 02. Testing payment not found scenario in payment method
     * ==========================================
     */
    public function test_payment_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment);
        $request = Request::create('/', 'POST', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b']);
        $response = $controller->payment($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PvitController
     * ==========================================
     * 03. Testing callback success scenario in callback method
     * ==========================================
     */
    public function test_callback_success_with_status_returns_json()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('update')->andReturnTrue();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment);
        $request = Request::create('/', 'POST', [
            'payment_id' => 'pid',
            'statut' => 200,
            'ref' => 'ref-1',
        ]);

        $response = $controller->callBack($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PvitController
     * ==========================================
     * 04. Testing callback failure scenario in callback method with non-200 status
     * ==========================================
     */
    public function test_callback_fail_with_status_returns_json()
    {
        // Mock the PaymentRequest to return a payment object with a null hook
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        // Create the controller instance with the mocked PaymentRequest
        $controller = $this->makeController($payment);
        $request = Request::create('/', 'POST', [
            'payment_id' => 'pid',
            'statut' => 400,
            'ref' => 'ref-1',
        ]);

        // We expect the callback to still return a JSON response with a 200 status code, even if the payment status is not 200
        $response = $controller->callBack($request);

        // The callback should return a JSON response with a 200 status code, regardless of the payment status
        $this->assertEquals(200, $response->getStatusCode());
    }
}
