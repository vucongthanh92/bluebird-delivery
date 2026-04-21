<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\PaymobController;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class PaymobControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): PaymobController
    {
        return new class($payment, $user) extends PaymobController {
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
     * GATEWAYS CONTROLLER - PaymobController
     * ==========================================
     * 01. Testing validation error in index method
     * 02. Testing validation error in credit method
     * ==========================================
     */
    public function test_credit_validation_error()
    {
        $controller = $this->makeController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $response = $controller->credit(Request::create('/', 'POST', []));
        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_credit_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $request = Request::create('/', 'POST', [
            'payment_id' => '11111111-1111-1111-1111-111111111111',
        ]);
        $response = $controller->credit($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_get_token_create_order_and_payment_token()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $controller = new class($payment, Mockery::mock(User::class)) extends PaymobController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return (object) [
                    'mode' => 'test',
                    'test_values' => json_encode([
                        'api_key' => 'key',
                        'iframe_id' => 'iframe',
                        'integration_id' => 'integration',
                    ]),
                ];
            }
            protected function cURL($url, $json)
            {
                return (object) ['token' => 'tok', 'id' => 'order-1'];
            }
        };

        $token = $controller->getToken();
        $this->assertSame('tok', $token);

        $order = $controller->createOrder('tok', (object) ['payment_amount' => 10, 'currency_code' => 'USD', 'id' => 'pid'], 'biz');
        $this->assertSame('order-1', $order->id);

        $paymentToken = $controller->getPaymentToken((object) ['id' => 'order-1'], 'tok', (object) ['payment_amount' => 10, 'currency_code' => 'USD'], (object) ['email' => 'a@b.com', 'name' => 'Name']);
        $this->assertSame('tok', $paymentToken);
    }

    public function test_callback_success_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('update')->andReturnTrue();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = new class($payment, Mockery::mock(User::class)) extends PaymobController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return (object) [
                    'mode' => 'test',
                    'test_values' => json_encode([
                        'hmac' => 'secret',
                    ]),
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
        };

        session()->put('payment_id', 'pid');
        $request = Request::create('/', 'GET', [
            'hmac' => hash_hmac('sha512', '1', 'secret'),
            'success' => 'true',
            'amount_cents' => '1',
        ]);
        $response = $controller->callback($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
