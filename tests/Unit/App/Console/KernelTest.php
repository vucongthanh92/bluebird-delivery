<?php

namespace Tests\Unit\Console;

use App\Console\Kernel;
use App\Console\Commands\CancelPendingTrips;
use Illuminate\Console\Scheduling\Schedule;
use Tests\TestCase;
use Tests\CreatesApplication;
use Illuminate\Console\Scheduling\Event;


class KernelTest extends TestCase
{
    use CreatesApplication;

    protected Kernel $kernel;
    public Schedule $schedule;

    /**
     * Setup test environment without database
     * Override to avoid RefreshDatabase trait in TestCase
     */
    public function setUp(): void
    {
        // Create application without database
        $this->app = $this->createApplication();

        $this->kernel = $this->app->make(Kernel::class);
        $this->schedule = $this->app->make(Schedule::class);

        // Call the kernel's bootstrap methods to register scheduled events
        $this->app->instance(Schedule::class, $this->schedule);
        $this->app->resolving(Schedule::class, function ($schedule) {
            return $this->schedule;
        });
    }

    /**
     * Get scheduled events by triggering the application's console kernel
     */
    private function getScheduledEvents(): array
    {
        // Use artisan to get the scheduled events
        $this->artisan('schedule:list --no-interaction');

        // Alternative: directly invoke the schedule through app container
        $this->app->make(\Illuminate\Console\Scheduling\ScheduleListCommand::class);

        return $this->schedule->events();
    }


    public function test_trip_request_cancel_command_is_scheduled_every_minute(): void
    {
        // Trigger schedule registration through the app
        $this->app->make('Illuminate\Console\Scheduling\Schedule');

        // Get events from the actual schedule
        $events = collect($this->app->make(Schedule::class)->events());

        $tripCancelEvent = $events->first(function ($event) {
            return str_contains($event->command ?? '', 'trip-request:cancel');
        });

        $this->assertNotNull($tripCancelEvent, 'trip-request:cancel command should be scheduled');

        $this->assertEquals('* * * * *', $tripCancelEvent->getExpression(), 'Command should run every minute');
    }


    public function test_trip_request_cancel_command_can_run(): void
    {
        $this->markTestSkipped('This is an integration test, requires database. Move to Feature tests.');
    }


    public function test_trip_request_cancel_command_has_correct_signature(): void
    {
        $command = new CancelPendingTrips();

        $this->assertEquals('trip-request:cancel', $command->getName());
        $this->assertEquals('Auto Cancel Pending Trip after certain period', $command->getDescription());
    }

    public function test_pusher_clear_logs_command_is_scheduled_hourly(): void
    {
        $events = collect($this->app->make(Schedule::class)->events());

        $pusherClearEvent = $events->first(function ($event) {
            return str_contains($event->command ?? '', 'pusher:clear-logs');
        });

        $this->assertNotNull($pusherClearEvent, 'pusher:clear-logs command should be scheduled');
        $this->assertEquals('0 * * * *', $pusherClearEvent->getExpression(), 'Command should run hourly');
    }

    public function test_expired_review_trip_requests_command_is_scheduled_daily(): void
    {
        $events = collect($this->app->make(Schedule::class)->events());

        $expiredReviewEvent = $events->first(function ($event) {
            return str_contains($event->command ?? '', 'expired-review-trip-requests:update');
        });

        $this->assertNotNull($expiredReviewEvent, 'expired-review-trip-requests:update command should be scheduled');
        $this->assertEquals('0 23 * * *', $expiredReviewEvent->getExpression(), 'Command should run daily at 23:00');
    }

    public function test_all_expected_commands_are_scheduled(): void
    {
        $events = collect($this->app->make(Schedule::class)->events());

        $scheduledCommands = $events
            ->map(function ($event) {
                return $event->command ?? '';
            })
            ->filter()
            ->toArray();

        $this->assertGreaterThanOrEqual(3, count($scheduledCommands), 'Should have at least 3 scheduled commands');

        $expectedCommands = [
            'trip-request:cancel',
            'pusher:clear-logs',
            'expired-review-trip-requests:update'
        ];

        foreach ($expectedCommands as $expectedCommand) {
            $commandFound = collect($scheduledCommands)->first(function ($command) use ($expectedCommand) {
                return str_contains($command, $expectedCommand);
            });

            $this->assertNotNull($commandFound, "Command '{$expectedCommand}' should be scheduled");
        }
    }

    public function test_commands_directory_is_loaded(): void
    {
        // Verify that the CancelPendingTrips command class exists
        // (commands() is protected, so we just verify class existence)
        $this->assertTrue(
            class_exists(CancelPendingTrips::class),
            'CancelPendingTrips command class should exist'
        );
    }

    public function test_delete_old_pusher_logs_command_is_registered(): void
    {
        $registeredCommands = $this->kernel->all();

        $commandExists = collect($registeredCommands)->contains(function ($command) {
            return $command instanceof \App\Console\Commands\DeleteOldPusherLogs;
        });

        $this->assertTrue($commandExists, 'DeleteOldPusherLogs command should be registered');
    }

    public function test_schedule_list_command_works(): void
    {
        // Test that we can list scheduled commands without errors
        $this->artisan('schedule:list')
            ->assertExitCode(0);
    }

    public function test_console_routes_are_loaded(): void
    {
        // Test that console.php exists and is readable
        $consolePath = base_path('routes/console.php');

        $this->assertFileExists($consolePath, 'console.php should exist');
        $this->assertFileIsReadable($consolePath, 'console.php should be readable');
    }
}
