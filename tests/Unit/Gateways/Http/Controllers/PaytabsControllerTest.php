<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\PaytabsController;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class PaytabsControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): PaytabsController
    {
        return new class($payment, $user) extends PaytabsController {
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
     * GATEWAYS CONTROLLER - PaytabsController
     * ==========================================
     * 01. Testing validation error in index method
     * ==========================================
     */
    public function test_payment_validation_error()
    {
        $controller = $this->makeController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $response = $controller->payment(Request::create('/', 'POST', []));
        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_payment_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $response = $controller->payment(Request::create('/', 'POST', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b']));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_callback_missing_tranref_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $controller = $this->makeController($payment, Mockery::mock(User::class));

        $request = Request::create('/', 'POST', ['payment_id' => 'pid']);
        $response = $controller->callback($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
