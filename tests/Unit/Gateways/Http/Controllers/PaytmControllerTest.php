<?php

namespace Tests\Unit\Gateways\Controllers;

use Tests\TestCase;
use Mockery;
use Modules\Gateways\Entities\PaymentRequest;
use Modules\Gateways\Http\Controllers\PaytmController;
use App\Models\User;

class PaytmControllerTest extends TestCase
{

    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaytmController
     * ==========================================
     * 01. Testing generateSalt_e returns string of correct length
     * ==========================================
     */
    public function test_generate_salt()
    {
        $controller = new PaytmController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $salt = $controller->generateSalt_e(6);
        $this->assertEquals(6, strlen($salt));
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaytmController
     * ==========================================
     * 02. Testing encrypt_e and decrypt_e roundtrip
     * ==========================================
     */
    public function test_encrypt_decrypt_roundtrip()
    {
        $controller = new PaytmController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $encrypted = $controller->encrypt_e('abc', 'key123');
        $decrypted = $controller->decrypt_e($encrypted, 'key123');

        $this->assertEquals('abc', $decrypted);
    }

    public function test_payment_validation_error()
    {
        $controller = new PaytmController(
            Mockery::mock(PaymentRequest::class),
            Mockery::mock(User::class)
        );

        $response = $controller->payment(\Illuminate\Http\Request::create('/', 'POST', []));
        $this->assertEquals(400, $response->getStatusCode());
    }


    /**
     * ==========================================
     * GATEWAYS CONTROLLER - PaytmController
     * ==========================================
     * 03. Testing payment not found scenario in payment method
     * ==========================================
     */
    public function test_payment_not_found_returns_200()
    {
        $payment = Mockery::mock(PaymentRequest::class);
        $payment->shouldReceive('where')->andReturnSelf();
        $payment->shouldReceive('first')->andReturn(null);

        $controller = new PaytmController($payment, Mockery::mock(User::class));
        $response = $controller->payment(\Illuminate\Http\Request::create('/', 'POST', [
            'payment_id' => 'd902f6cd-edf4-4db7-a5cb-1ce475dd088b',
            'INDUSTRY_TYPE_ID' => 'Retail',
            'CHANNEL_ID' => 'WEB',
        ]));

        $this->assertEquals(200, $response->getStatusCode());
    }
}
