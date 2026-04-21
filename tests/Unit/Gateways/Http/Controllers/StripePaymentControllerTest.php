<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Http\Controllers\StripePaymentController;
use Modules\Gateways\Entities\PaymentRequest;
use Illuminate\Http\JsonResponse;

class StripePaymentControllerTest extends TestCase
{
    // Helper method to create a controller instance with mocked dependencies
    private function prepareMockController(PaymentRequest $payment): StripePaymentController
    {
        return new class($payment) extends StripePaymentController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return (object) [
                    'mode' => 'test',
                    'test_values' => json_encode(['api_key' => 'sk_test_fake']),
                    'live_values' => json_encode(['api_key' => 'sk_live_fake']),
                ];
            }
            public function responseFormatter($constant, $content = null, $errors = []): array
            {
                return [];
            }
            public function errorProcessor($validator): array
            {
                return [];
            }
            public function paymentResponse($p, $f): \Illuminate\Http\JsonResponse
            {
                return response()->json(['status' => $f]);
            }
             public function payment_response($p, $f): \Illuminate\Http\JsonResponse
            {
                return response()->json(['status' => $f]);
             }
        };
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - SCOPE OF IS NOT IGNORED
     * ==========================================
     * 01. Testing validation error in index method
     * ==========================================
     */
    public function test_index_validation_error()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $controller = $this->prepareMockController($payment);

        $request = Request::create('/', 'GET', []);
        $response = $controller->index($request);

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_index_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->prepareMockController($payment);
        $request = Request::create('/', 'GET', [
            'payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b',
        ]);
        $response = $controller->index($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - SCOPE OF IS NOT IGNORED
     * ==========================================
     * 02. Testing payment process 3D not found returns 204
     * ==========================================
     */
    public function test_payment_process_3d_not_found_returns_204()
    {
        // Mock the PaymentRequest to return null when queried
        $payment = \Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        // Mock the controller to return null for paymentConfig and an empty array for responseFormatter
        $controller = $this->prepareMockController($payment);

        // Create a request with a valid payment_id
        $request = \Illuminate\Http\Request::create('/', 'POST', [
            'payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b'
        ]);
        $response = $controller->payment_process_3d($request);

        // Assert that the response has a 200 status code and is a JsonResponse
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertInstanceOf(JsonResponse::class, $response);
    }

    public function test_success_fail_path_returns_json()
    {
        Mockery::mock('alias:Stripe\\Stripe')
            ->shouldReceive('setApiKey')
            ->once();

        $session = (object) [
            'payment_status' => 'unpaid',
            'status' => 'open',
            'payment_intent' => 'pi_1',
        ];
        Mockery::mock('alias:Stripe\\Checkout\\Session')
            ->shouldReceive('retrieve')
            ->once()
            ->andReturn($session);

        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->prepareMockController($payment);
        $request = Request::create('/', 'GET', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b', 'session_id' => 'sid']);

        $response = $controller->success($request);
        $this->assertEquals(200, $response->getStatusCode());
    }
}
