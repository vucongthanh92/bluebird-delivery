<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('trip-request:cancel')->everyMinute();

        // Schedule the command to cancel pending trip requests without matched drivers
        $schedule->command('pending-trip-request:cancel')->everyMinute();

        // Clear pusher logs hourly
        $schedule->command('pusher:clear-logs')->hourly();

        // Schedule the command to update expired review trip requests
        $schedule->command('expired-review-trip-requests:update')->dailyAt('23:00');
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }

    protected $commands = [
        Commands\DeleteOldPusherLogs::class,
    ];
}
