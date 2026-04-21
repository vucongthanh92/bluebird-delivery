<?php

namespace App\Traits;

use Illuminate\Support\Facades\Notification;
use App\Notifications\SlackNotification;

trait UnloadedHelpers
{
    public static function setEnvironmentValue($envKey, $envValue)
    {
        $envFile = app()->environmentFilePath();
        $str = file_get_contents($envFile);
        $oldValue = env($envKey);
        if (strpos($str, $envKey) !== false) {
            $str = str_replace("{$envKey}={$oldValue}", "{$envKey}={$envValue}", $str);
        } else {
            $str .= "{$envKey}={$envValue}\n";
        }

        if (!file_exists($envFile)) {
            $slackWebHook = config('services.slack.notifications.webhook_channel');
            Notification::route('slack', $slackWebHook)->notify(new SlackNotification($envFile . "-" . $envKey . ":File is not exist!"));
            return $envValue;
        }

        if (!is_writable($envFile)) {
            $slackWebHook = config('services.slack.notifications.webhook_channel');
            Notification::route('slack', $slackWebHook)->notify(new SlackNotification($envFile . "-" . $envKey . ":File not writable!"));
            return $envValue;
        }

        $fp = fopen($envFile, 'w');
        fwrite($fp, $str);
        fclose($fp);
        return $envValue;
    }
}
