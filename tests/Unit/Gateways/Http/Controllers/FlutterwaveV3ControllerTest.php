<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\FlutterwaveV3Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class FlutterwaveV3ControllerTest extends TestCase
{

    // Helper method to create a controller instance with mocked dependencies
    private function makeController(PaymentRequest $payment, User $user): FlutterwaveV3Controller
    {
        return new class($payment, $user) extends FlutterwaveV3Controller {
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
            // public function paymentResponse($p, $f): \Illuminate\Http\JsonResponse
            // {
            //     return response()->json(['status' => $f]);
            // }
            public function paymentResponse($p, $f): JsonResponse
            {
                return response()->json([], 200);
            }
        };
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - FlutterwaveV3Controller
     * ==========================================
     * 01. Testing validation error in index method
     * ==========================================
     */
    public function test_initialize_validation_error()
    {
        $controller = $this->makeController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $response = $controller->initialize(Request::create('/', 'POST', []));
        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_initialize_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $request = Request::create('/', 'POST', ['payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b']);
        $response = $controller->initialize($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_callback_fail_returns_json()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn((object) ['hook' => null]);

        $controller = $this->makeController($payment, Mockery::mock(User::class));
        $request = Request::create('/', 'GET', [
            'payment_id' => 'pid',
            'status' => 'failed',
        ]);

        $response = $controller->callback($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
