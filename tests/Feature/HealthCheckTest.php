<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\HealthCheckController;
use Laravel\Reverb\Facades\Reverb;

class HealthCheckTest extends TestCase
{
    public function test_cache_redis()
    {
        $payload = [
            "message" => "hello redis",
        ];

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->healthcheckCache, $payload);
        $response->assertStatus(200)
            ->assertJsonStructure(["status","success","message"]);
    }

    public function test_notification_fcm()
    {
        $payload = [
            "id" => "55ebf072-9b42-4dbd-84d3-d31e1794e552",
            "title" => "test notification",
            "content" => "13-01-2025 notail test 01"
        ];

        $response = $this->get($this->appConfig->restUrl . $this->appConfig->healthcheckFCM, $payload);
        $response->assertStatus(200)
            ->assertJsonStructure(["status","success"]);
    }
}
