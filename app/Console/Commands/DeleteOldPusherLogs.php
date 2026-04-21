<?php

namespace App\Console\Commands;

use App\Models\PusherMessageLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeleteOldPusherLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pusher:clear-logs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Delete Pusher message logs that are over 6 hours old';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $cutoff = Carbon::now()->subHours(6);
        
        $deleted = PusherMessageLog::where('created_at', '<', $cutoff)->delete();
        
        $this->info("Deleted {$deleted} old Pusher message logs.");
    }
} 