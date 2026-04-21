<?php

namespace Tests\Unit\Gateways\Http\Controllers;

require_once __DIR__ . '/../../../../Helpers/BkashPaymentCurlMock.php';

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\BkashPaymentController;
use App\Models\User;

class BkashPaymentControllerTest extends TestCase
{
    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): BkashPaymentController
    {
        return new class($payment, $user) extends BkashPaymentController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return (object) [
                    'mode' => 'test',
                    'test_values' => json_encode([
                        'app_key' => 'key',
                        'app_secret' => 'secret',
                        'username' => 'user',
                        'password' => 'pass',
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
            public function paymentResponse($p, $f): \Illuminate\Http\JsonResponse
            {
                return response()->json(['status' => $f]);
            }
        };
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - BkashPaymentController
     * ==========================================
     * 01. Testing validation error for make_tokenize_payment method.
     * ==========================================
     */
    public function test_make_tokenize_payment_validation_error()
    {
        $controller = $this->makeController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $response = $controller->make_tokenize_payment(Request::create('/', 'POST', []));
        $this->assertEquals(400, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - BkashPaymentController
     * ==========================================
     * 02. Testing not found scenario for make_tokenize_payment method.
     * ==========================================
     */
    public function test_make_tokenize_payment_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment, Mockery::mock(User::class));

        $request = Request::create('/', 'POST', [
            'payment_id' => '11111111-1111-1111-1111-111111111111',
        ]);
        $response = $controller->make_tokenize_payment($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - BkashPaymentController
     * ==========================================
     * 03. Testing callback success scenario for make_tokenize_payment method.
     * ==========================================
     */
    public function test_callback_success_returns_json()
    {
        $GLOBALS['__curl_mock_response'] = json_encode([
            'statusCode' => '0000',
            'trxID' => 'trx-1',
        ]);

        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('update')->andReturnTrue();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment, Mockery::mock(User::class));

        $_GET['paymentID'] = 'pid';
        $_GET['token'] = 'token';

        $request = Request::create('/', 'GET', ['payment_id' => 'pid']);
        $response = $controller->callback($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - BkashPaymentController
     * ==========================================
     * 04. Testing get token scenario for make_tokenize_payment method.
     * ==========================================
     */
    public function test_get_token_returns_array()
    {
        $GLOBALS['__curl_mock_response'] = json_encode([
            'id_token' => 'token',
        ]);

        $controller = new class(Mockery::mock(PaymentRequest::class), Mockery::mock(User::class)) extends BkashPaymentController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return (object) [
                    'mode' => 'test',
                    'test_values' => json_encode([
                        'app_key' => 'key',
                        'app_secret' => 'secret',
                        'username' => 'user',
                        'password' => 'pass',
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
        };

        $token = $controller->getToken();

        $this->assertSame('token', $token['id_token']);
    }
}
