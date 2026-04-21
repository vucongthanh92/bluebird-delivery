<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\PaystackController;
use App\Models\User;

class PaystackControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): PaystackController
    {
        return new class($payment, $user) extends PaystackController {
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
        };
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaystackController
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


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaystackController
     * ==========================================
     * 02. Testing payment not found returns 200
     * ==========================================
     */
    public function test_index_not_found()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment, Mockery::mock(User::class));

        $response = $controller->index(Request::create('/', 'GET', ['payment_id' => '11111111-1111-1111-1111-111111111111']));
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_redirect_to_gateway_returns_redirect_response()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $controller = $this->makeController($payment, Mockery::mock(User::class));

        \Unicodeveloper\Paystack\Facades\Paystack::shouldReceive('getAuthorizationUrl')
            ->once()
            ->andReturn(new class {
                public function redirectNow()
                {
                    return redirect()->to('https://example.com');
                }
            });

        $response = $controller->redirectToGateway(Request::create('/', 'GET', []));
        $this->assertEquals(302, $response->getStatusCode());
    }

    public function test_handle_gateway_callback_fail_returns_json()
    {
        \Unicodeveloper\Paystack\Facades\Paystack::shouldReceive('getPaymentData')
            ->once()
            ->andReturn([
                'status' => false,
                'data' => ['orderID' => 'order-1'],
            ]);

        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $request = Request::create('/', 'GET', ['trxref' => 'trx']);

        $response = $controller->handleGatewayCallback($request);
        $this->assertEquals(200, $response->getStatusCode());
    }
}
