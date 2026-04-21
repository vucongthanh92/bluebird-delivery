<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\MercadoPagoController;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class MercadoPagoControllerTest extends TestCase
{
    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): MercadoPagoController
    {
        return new class($payment, $user) extends MercadoPagoController {
            public function paymentConfig($key, $settingsType): ?object
            {
                return (object) [
                    'mode' => 'test',
                    'test_values' => json_encode(['access_token' => 'fake-access-token']),
                    'live_values' => json_encode(['access_token' => 'fake-live-access-token']),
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
    }

    /**
     * ==========================================
     * GATEWAYS CONTROLLER - MercadoPagoController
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
     * GATEWAYS CONTROLLER - MercadoPagoController
     * ==========================================
     * 02. Testing not found scenario in index method
     * ==========================================
     */
    public function test_index_not_found_returns_200()
    {
        // Mock the PaymentRequest to return null for the first() method
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        // Even if the payment is not found, we expect a 200 response with a message
        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $response = $controller->index(Request::create('/', 'GET', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b']));

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - MercadoPagoController
     * ==========================================
     * 03. Testing failed payment scenario in make_payment method
     * ==========================================
     */
    public function test_make_payment_fail_returns_json()
    {
        // Mock the MercadoPago SDK and its classes
        Mockery::mock('alias:MercadoPago\\SDK')
            ->shouldReceive('setAccessToken')
            ->with('fake-access-token')
            ->once();

        $paymentObj = Mockery::mock('overload:MercadoPago\\Payment');
        $paymentObj->shouldReceive('save')
            ->once()
            ->andSet('status', 'failed')
            ->andSet('id', 'mp-1');

        Mockery::mock('overload:MercadoPago\\Payer');

        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment, Mockery::mock(User::class));

        $request = Request::create('/', 'POST', [
            'payment_id' => 'pid',
            'transactionAmount' => 10,
            'token' => 'tok',
            'description' => 'desc',
            'installments' => 1,
            'paymentMethodId' => 'visa',
            'issuer' => 1,
            'payer' => [
                'email' => 'a@b.com',
                'identification' => ['type' => 'CPF', 'number' => '123'],
            ],
        ]);

        $response = $controller->make_payment($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
