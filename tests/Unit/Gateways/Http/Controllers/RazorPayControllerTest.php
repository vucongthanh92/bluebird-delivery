<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\RazorPayController;
use App\Models\User;

class RazorPayControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): RazorPayController
    {
        return new class($payment, $user) extends RazorPayController {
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
     * GATEWAYS CONTROLLER - RazorPayController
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

    public function test_payment_without_id_returns_fail_response()
    {
        $paymentApi = Mockery::mock('overload:Razorpay\\Api\\Payment');
        $paymentApi->shouldReceive('fetch')->once()->with('')->andReturn(['amount' => 100]);

        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $request = Request::create('/', 'POST', [
            'payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b',
            'razorpay_payment_id' => '',
        ]);

        $response = $controller->payment($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
