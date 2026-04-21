<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class RunTestAndNotifySlack extends Command
{
    protected $signature = 'run:test {--format=} {--filter=}';
    protected $description = 'Run unit tests and send notification to Slack';

    public function handle()
    {
        $this->info('Running unit tests...');

        // Get the format option, default to 'text' if not provided
        $param = $this->option('format');

        // Validate the filter option
        $filter = '';
        if ($this->option('filter')) {
            $filter = " --filter " . $this->option('filter');
        }

        $output = [];
        $status = null;

        // Determine the command to execute based on the format option
        switch ($param) {
            case 'xml': {
                    // run tests with XML coverage on Codeship
                    // some environments have added on Codeship env
                    exec('APP_ENV=testing XDEBUG_MODE=coverage vendor/bin/phpunit --coverage-clover=coverage.xml' . $filter, $output, $status);
                    break;
                }
            case 'html': {
                    exec("APP_ENV=testing XDEBUG_MODE=coverage vendor/bin/phpunit --testdox --coverage-html --display-warnings tests/Report/" . $filter, $output, $status);
                    break;
                }
            case 'text': {
                    exec("APP_ENV=testing XDEBUG_MODE=coverage vendor/bin/phpunit --testdox --coverage-text --display-warnings" . $filter, $output, $status);
                    break;
                }
            default: {
                    exec("APP_ENV=testing php artisan test --display-warnings" . $filter, $output, $status);
                    break;
                }
        }

        $result = implode("\n", $output);
        $this->info($result);

        $slackWebHook = config('services.slack.notifications.webhook_channel');
        $message = "test time:" . now()->toDateTimeString() . "\n";
        $message .= $status === 0
            ? "✅ *Unit Tests Passed*\n{$result}\n"
            : "❌ *Unit Tests Failed*\n{$result}\n";

        // Notification::route('slack', $slackWebHook)->notify(new SlackNotification($message));
        if (!empty($slackWebHook)) {
            try {
                $resp = Http::asJson()->post($slackWebHook, [
                    'text' => $message,
                ]);

                if ($resp->failed()) {
                    $this->error('Slack webhook failed: ' . $resp->status() . ' ' . $resp->body());
                } else {
                    $this->info('Notification sent to Slack.');
                }
            } catch (\Throwable $e) {
                $this->error('Slack webhook exception: ' . $e->getMessage());
            }
        } else {
            $this->warn('Slack webhook empty; skip sending.');
        }

        $this->info('Notification sent to Slack.');
    }
}
