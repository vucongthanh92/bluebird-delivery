<?php

namespace Tests\Unit\Gateways\Http\Controllers;

use Modules\Gateways\Http\Controllers\PaytmController;
use Modules\Gateways\Http\Controllers\SslCommerzPaymentController;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class TestableSslCommerzPaymentController extends SslCommerzPaymentController
{
    public $error;

    public function __construct() {}

    public function callHashVerify(string $password, array $data): bool
    {
        return $this->SSLCOMMERZ_hash_verify($password, $data);
    }
}

class GatewayControllerUtilityTest extends TestCase
{
    public function test_paytm_encrypt_and_decrypt_round_trip(): void
    {
        $controller = $this->newPaytmControllerWithoutConstructor();
        $plainText = 'order_12345';
        $key = '1234567890123456';

        $encrypted = $controller->encrypt_e($plainText, $key);
        $decrypted = $controller->decrypt_e($encrypted, $key);

        $this->assertIsString($encrypted);
        $this->assertSame($plainText, $decrypted);
    }

    public function test_paytm_generate_salt_and_check_string(): void
    {
        $controller = $this->newPaytmControllerWithoutConstructor();

        $previousLevel = error_reporting();
        error_reporting($previousLevel & ~E_DEPRECATED);
        $salt = $controller->generateSalt_e(8);
        error_reporting($previousLevel);

        $this->assertSame(8, strlen($salt));
        $this->assertSame('', $controller->checkString_e('null'));
        $this->assertSame('ok', $controller->checkString_e('ok'));
    }

    public function test_paytm_get_array_to_string_helpers(): void
    {
        $controller = $this->newPaytmControllerWithoutConstructor();

        $array = [
            'a' => 'alpha',
            'b' => 'REFUND_VALUE',
            'c' => 'beta|pipe',
            'd' => 'gamma',
        ];

        $this->assertSame('alpha|gamma', $controller->getArray2Str($array));
        $this->assertSame('alpha|REFUND_VALUE|beta|pipe|gamma', $controller->getArray2StrForVerify($array));
    }

    public function test_paytm_checksum_verification(): void
    {
        $controller = $this->newPaytmControllerWithoutConstructor();
        $key = '1234567890123456';

        $payload = [
            'MID' => 'merchant_1',
            'ORDER_ID' => 'order_1',
            'TXN_AMOUNT' => '10.00',
        ];

        $previousLevel = error_reporting();
        error_reporting($previousLevel & ~E_DEPRECATED);
        $checksum = $controller->getChecksumFromArray($payload, $key);
        error_reporting($previousLevel);
        $payload['CHECKSUMHASH'] = $checksum;

        $this->assertSame('TRUE', $controller->verifychecksum_e($payload, $key, $checksum));
        $this->assertArrayNotHasKey('CHECKSUMHASH', $controller->removeCheckSumParam($payload));
    }

    public function test_sslcommerz_hash_verify_returns_true_when_signature_matches(): void
    {
        $controller = $this->newSslCommerzControllerWithoutConstructor();

        $storePassword = 'store-password';
        $postData = [
            'amount' => '100.00',
            'currency' => 'USD',
            'status' => 'VALID',
        ];

        $postData['verify_key'] = 'amount,currency,status';
        $verifySign = $this->buildSslCommerzVerifySign($storePassword, $postData);
        $postData['verify_sign'] = $verifySign;

        $this->assertTrue($this->invokeSslHashVerify($controller, $storePassword, $postData));
    }

    public function test_sslcommerz_hash_verify_returns_false_when_signature_mismatches(): void
    {
        $controller = $this->newSslCommerzControllerWithoutConstructor();

        $postData = [
            'amount' => '100.00',
            'currency' => 'USD',
            'verify_key' => 'amount,currency',
            'verify_sign' => 'invalid-signature',
        ];

        $this->assertFalse($this->invokeSslHashVerify($controller, 'store-password', $postData));
    }

    private function newPaytmControllerWithoutConstructor(): PaytmController
    {
        $reflection = new ReflectionClass(PaytmController::class);
        return $reflection->newInstanceWithoutConstructor();
    }

    private function newSslCommerzControllerWithoutConstructor(): TestableSslCommerzPaymentController
    {
        return new TestableSslCommerzPaymentController();
    }

    private function invokeSslHashVerify(TestableSslCommerzPaymentController $controller, string $storePassword, array $postData): bool
    {
        return $controller->callHashVerify($storePassword, $postData);
    }

    private function buildSslCommerzVerifySign(string $storePassword, array $postData): string
    {
        $verifyKeys = explode(',', $postData['verify_key']);
        $signData = [];
        foreach ($verifyKeys as $key) {
            if (isset($postData[$key])) {
                $signData[$key] = $postData[$key];
            }
        }
        $signData['store_passwd'] = md5($storePassword);
        ksort($signData);

        $parts = [];
        foreach ($signData as $key => $value) {
            $parts[] = $key . '=' . $value;
        }

        return md5(implode('&', $parts));
    }
}
