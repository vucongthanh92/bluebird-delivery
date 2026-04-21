<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Notifications\FcmNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Notifications\Notifiable;

class TestSendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    use Notifiable;

    protected $notification;

    /**
     * Create a new job instance.
     */
    public function __construct($notification)
    {
        $this->notification = $notification;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        sendDeviceNotification(
            fcm_token: $this->notification['fcm_token'],
            title: $this->notification['title'],
            description: $this->notification['description'],
            image: $this->notification['image'] ?? null,
            ride_request_id: $this->notification['ride_request_id'] ?? null,
            type: $this->notification['type'] ?? null,
            action: $this->notification['action'] ?? null,
            user_id: $this->notification['user_id'] ?? null,
        );
    }
}
