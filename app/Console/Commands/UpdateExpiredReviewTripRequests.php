<?php

namespace App\Console\Commands;

use Modules\TripManagement\Entities\TripRequest;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification;
use App\Notifications\SlackNotification;

class UpdateExpiredReviewTripRequests extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'expired-review-trip-requests:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update field `expired_review` of trip requests to 1 where the trip request is older than 7 days and the field is null';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $durationExpire = Carbon::now()->subDays(7);

        $tripUpdated = TripRequest::where('created_at', '<', $durationExpire)
            ->where('expired_review', '=', 0)
            ->update(['expired_review' => 1]);

        $slackWebHook = config('services.slack.notifications.webhook_channel');
        $message = "Trip requests updated with expired_review at " . now()->toDateTimeString() . "\n"
            . 'There are ' . $tripUpdated . ' trip requests updated with expired_review';

        Notification::route('slack', $slackWebHook)->notify(new SlackNotification($message));
        $this->info($message);
    }
}
