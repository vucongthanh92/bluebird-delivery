<?php

namespace App\Traits;

use App\Models\PusherMessageLog;

trait LogsPusherMessages
{
    protected function logPusherMessage()
    {
        if (method_exists($this, 'broadcastAs') && method_exists($this, 'broadcastWith')) {
            PusherMessageLog::create([
                'channel_name' => $this->broadcastAs(),
                'message' => json_encode($this->broadcastWith())
            ]);
        }
        else if (method_exists($this, 'broadcastAs')) {
            PusherMessageLog::create([
                'channel_name' => $this->broadcastAs(),
                'message' => '{}'
            ]);
        }
    }
}
