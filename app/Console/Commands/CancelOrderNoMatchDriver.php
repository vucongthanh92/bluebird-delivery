<?php

namespace App\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Modules\TripManagement\Entities\TripRequest;
use App\Events\SchedulePendingTripCancelledEvent;

class CancelOrderNoMatchDriver extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pending-trip-request:cancel';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto Cancel Pending Trip after certain period';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Calculate the cutoff time for active trip requests
        $activeMinutes = now()->subMinutes(get_cache('trip_request_active_time') ?? 15);
        $pendingTripRequests = TripRequest::whereIn('current_status', [PENDING])
            ->where('updated_at', '<', $activeMinutes)
            ->whereDoesntHave('tempTripNotifications')
            ->get();

        foreach ($pendingTripRequests as $tripRequest) {
            // send message to channel on Pusher, replace for flow FCM action
            try {
                checkPusherConnection(SchedulePendingTripCancelledEvent::broadcast($tripRequest));
            } catch (Exception $e) {
                report($e);
            }
        }

        TripRequest::whereIn('current_status', [PENDING])
            ->where('updated_at', '<', $activeMinutes)
            ->whereDoesntHave('tempTripNotifications')
            ->update([
                'current_status' => 'cancelled',
            ]);
    }
}
