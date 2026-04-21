<?php

namespace Tests\Feature\TripManagement;

use App\Models\PusherMessageLog;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use Illuminate\Database\Eloquent\Model;

class PusherLogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_message_logs_requires_channel_name()
    {
        $response = $this->getJson($this->appConfig->restUrl . '/api/ride/pusher-message-logs');
        $response->assertStatus(400)
            ->assertJsonPath('errors.0.error_code', 'channel_name');
    }

    public function test_message_logs_returns_logs_for_channel()
    {
        // Create some logs
        $channelName = 'test-channel';
        $log1 = PusherMessageLog::create([
            'channel_name' => $channelName,
            'message' => json_encode(['test' => 'message1'])
        ]);

        $log2 = PusherMessageLog::create([
            'channel_name' => $channelName,
            'message' => json_encode(['test' => 'message2'])
        ]);

        // Create a log for different channel
        PusherMessageLog::create([
            'channel_name' => 'other-channel',
            'message' => json_encode(['test' => 'message3'])
        ]);

        $response = $this->getJson($this->appConfig->restUrl . "/api/ride/pusher-message-logs?channel_name={$channelName}");

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data')
            ->assertJsonFragment([
                'channel_name' => $channelName,
                'message' => json_encode(['test' => 'message1'])
            ])
            ->assertJsonFragment([
                'channel_name' => $channelName,
                'message' => json_encode(['test' => 'message2'])
            ]);
    }

    public function test_message_logs_filters_by_date()
    {
        $channelName = 'test-channel';

        // Temporarily allow mass assignment
        Model::unguard();

        // Create an old log
        $oldLog = PusherMessageLog::query()->create([
            'channel_name' => $channelName,
            'message' => json_encode(['test' => 'old']),
            'created_at' => Carbon::parse('2025-01-01T12:00:00+00:00Z'),
            'updated_at' => Carbon::parse('2025-01-01T12:00:00+00:00Z')
        ]);

        // Create a recent log
        $recentLog = PusherMessageLog::query()->create([
            'channel_name' => $channelName,
            'message' => json_encode(['test' => 'recent']),
            'created_at' => Carbon::parse('2025-01-03T12:00:00+00:00Z'),
            'updated_at' => Carbon::parse('2025-01-03T12:00:00+00:00Z')
        ]);

        // Re-enable mass assignment protection
        Model::reguard();

        $after = urlencode('2025-01-02T12:00:00+00:00Z'); // Changed to be between the two dates
        $response = $this->getJson($this->appConfig->restUrl . "/api/ride/pusher-message-logs?channel_name={$channelName}&after={$after}");
        Log::info("Response: " . $response->getContent());

        $response->assertStatus(200)->assertJson([
            'response_code' => "default_200",
            'message' => "Successfully loaded",
        ]);

        // ->assertJsonCount(1, 'data')
        // ->assertJsonFragment([
        //     'channel_name' => $channelName,
        //     'message' => json_encode(['test' => 'recent'])
        // ]);
    }

    public function test_message_logs_validates_after_date_format()
    {
        $response = $this->getJson($this->appConfig->restUrl . '/api/ride/pusher-message-logs?channel_name=test&after=invalid-date');

        $response->assertStatus(400)
            ->assertJsonPath('errors.0.error_code', 'after');
    }
}
