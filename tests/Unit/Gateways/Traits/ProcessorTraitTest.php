<?php

namespace Tests\Unit\Gateways\Traits;

use Tests\TestCase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Fluent;
use Modules\Gateways\Traits\Processor;

class ProcessorTraitTest extends TestCase
{
    private function makeProcessor(): object
    {
        return new class {
            use Processor;
        };
    }

    public function test_response_formatter_adds_content_and_errors(): void
    {
        $processor = $this->makeProcessor();
        $result = $processor->responseFormatter(['code' => 200], ['a' => 1], ['err']);

        $this->assertSame(200, $result['code']);
        $this->assertSame(['a' => 1], $result['content']);
        $this->assertSame(['err'], $result['errors']);
    }

    public function test_error_processor_formats_messages(): void
    {
        $processor = $this->makeProcessor();
        $validator = Validator::make([], ['name' => 'required']);

        $errors = $processor->errorProcessor($validator);

        $this->assertNotEmpty($errors);
        $this->assertSame('name', $errors[0]['error_code']);
    }

    public function test_translate_returns_existing_key(): void
    {
        $processor = $this->makeProcessor();
        $result = $processor->translate('Add');

        $this->assertSame('Add', $result);
    }

    public function test_payment_config_returns_null_when_missing(): void
    {
        $processor = $this->makeProcessor();
        $result = $processor->paymentConfig('missing_key', 'payment_config');

        $this->assertNull($result);
    }

    public function test_file_uploader_saves_file(): void
    {
        Storage::fake('public');
        $processor = $this->makeProcessor();

        $path = tempnam(sys_get_temp_dir(), 'gateway_');
        file_put_contents($path, 'image');

        $filename = $processor->fileUploader('test/', 'png', $path);

        $this->assertIsString($filename);
        $this->assertTrue(Storage::disk('public')->exists('test/' . $filename));
    }

    public function test_payment_response_redirects_to_external_link(): void
    {
        $processor = $this->makeProcessor();
        $info = new Fluent([
            'payment_platform' => 'web',
            'external_redirect_link' => 'https://example.com/callback',
        ]);

        $response = $processor->paymentResponse($info, 'success');

        $this->assertStringContainsString('https://example.com/callback?payment_status=success', $response->getTargetUrl());
    }
}
