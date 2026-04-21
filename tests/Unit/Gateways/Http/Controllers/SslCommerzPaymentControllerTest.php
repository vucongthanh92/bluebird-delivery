<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\SslCommerzPaymentController;
use App\Models\User;

class SslCommerzPaymentControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): SslCommerzPaymentController
    {
        return new class($payment, $user) extends SslCommerzPaymentController {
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
     * GATEWAYS CONTROLLER - SslCommerzPaymentController
     * ==========================================
     * 01. Testing validation error in index method
     * ==========================================
     */
    public function test_index_validation_error()
    {
        $controller = $this->makeController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $response = $controller->index(Request::create('/', 'GET', []));
        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_index_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $response = $controller->index(Request::create('/', 'GET', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b']));
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_failed_returns_json()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) []);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $response = $controller->failed(Request::create('/', 'GET', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b']));
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_canceled_returns_json()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) []);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $response = $controller->canceled(Request::create('/', 'GET', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b']));
        $this->assertEquals(200, $response->getStatusCode());
    }
}
