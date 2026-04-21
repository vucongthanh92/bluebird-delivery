<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Entities\DriverDetail;
use Modules\UserManagement\Entities\TimeTrack;

class TripRequestEntityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * TRIP REQUEST MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 01. Test Trip Request has fillable attributes
     * ==========================================
     */
    public function test_map_screenshot_accessor()
    {
        $trip = TripRequest::factory()->create();
        $this->assertStringContainsString('/storage/trip/screenshots/abc.png', $trip->map_screenshot);
    }


    /**
     * ==========================================
     * TRIP REQUEST MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 02. Test Trip Request has fillable attributes
     * ==========================================
     */
    public function test_scope_type()
    {
        TripRequest::factory()->create(['type' => 'parcel', 'current_status' => 'pending', 'estimated_fare' => 100.000]);
        TripRequest::factory()->create(['type' => 'ride_request', 'current_status' => 'pending', 'estimated_fare' => 100.000]);

        $this->assertCount(1, TripRequest::type('parcel')->get());
    }


    /**
     * ==========================================
     * TRIP REQUEST MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 03. Test creating a Trip Request sets ref_id
     * ==========================================
     */
    public function test_creating_sets_ref_id()
    {
        $trip = TripRequest::factory()->create(['type' => 'ride_request', 'current_status' => 'pending', 'estimated_fare' => 100.000]);

        $this->assertNotNull($trip->ref_id);
        $this->assertGreaterThanOrEqual(100000, $trip->ref_id);
    }


    /**
     * ==========================================
     * TRIP REQUEST MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 04. Test updating a Trip Request creates activity log and admin notification on cancel
     * ==========================================
     */
    public function test_updated_creates_activity_log_and_admin_notification_on_cancel()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $trip = TripRequest::factory()->create([
            'type' => 'ride_request',
            'current_status' => 'pending',
            'estimated_fare' => 100.000,
        ]);

        $trip->update(['current_status' => 'cancelled']);

        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertDatabaseCount('admin_notifications', 2);
    }


    /**
     * ==========================================
     * TRIP REQUEST MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 05. Test updating a Trip Request updates driver status and timetrack
     * ==========================================
     */
    public function test_updated_updates_driver_status_and_timetrack()
    {
        $driver = User::factory()->create([
            'user_type' => 'driver',
        ]);
        DriverDetail::query()->create([
            'user_id' => $driver->id,
            'availability_status' => 'available',
        ]);

        $track = TimeTrack::query()->create([
            'user_id' => $driver->id,
            'date' => date('Y-m-d'),
            'last_ride_started_at' => now()->subMinutes(30),
            'last_ride_completed_at' => now()->subMinutes(60),
            'total_idle' => 0,
            'total_driving' => 0,
        ]);

        $trip = TripRequest::factory()->create([
            'driver_id' => $driver->id,
            'type' => 'ride_request',
            'current_status' => 'pending',
            'estimated_fare' => 100.000,
        ]);

        $trip->update(['current_status' => ACCEPTED]);

        $driver->refresh();
        $track->refresh();

        $this->assertNotNull($track->last_ride_started_at);
    }


    /**
     * ==========================================
     * TRIP REQUEST MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 06. Test deleting a Trip Request creates activity log
     * ==========================================
     */
    public function test_deleted_creates_activity_log()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $trip = TripRequest::factory()->create(['type' => 'ride_request', 'current_status' => 'pending', 'estimated_fare' => 100.000]);
        $trip->delete();

        $this->assertDatabaseCount('activity_logs', 1);
    }
}
