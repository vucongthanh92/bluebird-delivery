<?php

namespace App\Jobs;

use Tests\Unit\Jobs\JobNotificationSpy;

function sendDeviceNotification(
    $fcm_token,
    $title,
    $description,
    $image = null,
    $ride_request_id = null,
    $type = null,
    $action = null,
    $user_id = null,
    $user_name = null,
    array $notificationData = []
) {
    JobNotificationSpy::record([
        'fcm_token' => $fcm_token,
        'title' => $title,
        'description' => $description,
        'image' => $image,
        'ride_request_id' => $ride_request_id,
        'type' => $type,
        'action' => $action,
        'user_id' => $user_id,
        'user_name' => $user_name,
        'notificationData' => $notificationData,
    ]);

    return true;
}

namespace Tests\Unit\Jobs;

use App\Jobs\SendPushNotificationForAllUserJob;
use App\Jobs\SendPushNotificationJob;
use App\Jobs\SendSinglePushNotificationJob;
use App\Jobs\TestSendPushNotificationJob;
use Tests\TestCase;

class JobNotificationSpy
{
    private static array $calls = [];

    public static function reset(): void
    {
        self::$calls = [];
    }

    public static function record(array $payload): void
    {
        self::$calls[] = $payload;
    }

    public static function calls(): array
    {
        return self::$calls;
    }
}

class PushNotificationJobsTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        JobNotificationSpy::reset();
    }

    public function test_send_push_notification_job_with_notify_list(): void
    {
        $notification = $this->baseNotification();

        $activeUser = (object) [
            'user' => (object) [
                'is_active' => true,
                'fcm_token' => 'token-1',
                'id' => 1,
            ],
        ];

        $inactiveUser = (object) [
            'user' => (object) [
                'is_active' => false,
                'fcm_token' => 'token-2',
                'id' => 2,
            ],
        ];

        $job = new SendPushNotificationJob($notification, [$activeUser, $inactiveUser]);
        $job->handle();

        $calls = JobNotificationSpy::calls();
        $this->assertCount(1, $calls);
        $this->assertSame('token-1', $calls[0]['fcm_token']);
        $this->assertSame('Hello', $calls[0]['title']);
    }

    public function test_send_push_notification_job_with_inline_users(): void
    {
        $notification = $this->baseNotification() + [
            'user' => [
                ['fcm_token' => 'token-1', 'user_id' => null],
                ['fcm_token' => 'token-2', 'user_id' => null],
            ],
        ];

        $job = new SendPushNotificationJob($notification);
        $job->handle();

        $calls = JobNotificationSpy::calls();
        $this->assertCount(2, $calls);
        $this->assertSame('token-1', $calls[0]['fcm_token']);
        $this->assertSame('token-2', $calls[1]['fcm_token']);
    }

    public function test_send_push_notification_for_all_user_job(): void
    {
        $notification = $this->baseNotification();

        $user = (object) [
            'id' => 10,
            'fcm_token' => 'token-10',
        ];

        $job = new SendPushNotificationForAllUserJob($notification, [$user]);
        $job->handle();

        $calls = JobNotificationSpy::calls();
        $this->assertCount(1, $calls);
        $this->assertSame('token-10', $calls[0]['fcm_token']);
        $this->assertSame(10, $calls[0]['user_id']);
    }

    public function test_send_single_push_notification_job_with_string_token(): void
    {
        $notification = (object) [
            'fcm_token' => 'token-1',
            'title' => 'Hello',
            'description' => 'World',
        ];

        $job = new SendSinglePushNotificationJob($notification);
        $job->handle();

        $calls = JobNotificationSpy::calls();
        $this->assertCount(1, $calls);
        $this->assertSame('token-1', $calls[0]['fcm_token']);
    }

    public function test_send_single_push_notification_job_with_multiple_tokens(): void
    {
        $notification = (object) [
            'fcm_token' => ['token-1', 'token-2'],
            'title' => 'Hello',
            'description' => 'World',
        ];

        $job = new SendSinglePushNotificationJob($notification);
        $job->handle();

        $calls = JobNotificationSpy::calls();
        $this->assertCount(2, $calls);
        $this->assertSame('token-1', $calls[0]['fcm_token']);
        $this->assertSame('token-2', $calls[1]['fcm_token']);
    }

    public function test_send_push_notification_test_job(): void
    {
        $notification = $this->baseNotification() + [
            'fcm_token' => 'token-1',
        ];

        $job = new TestSendPushNotificationJob($notification);
        $job->handle();

        $calls = JobNotificationSpy::calls();
        $this->assertCount(1, $calls);
        $this->assertSame('token-1', $calls[0]['fcm_token']);
    }

    private function baseNotification(): array
    {
        return [
            'title' => 'Hello',
            'description' => 'World',
            'image' => null,
            'ride_request_id' => null,
            'type' => null,
            'action' => null,
        ];
    }
}
