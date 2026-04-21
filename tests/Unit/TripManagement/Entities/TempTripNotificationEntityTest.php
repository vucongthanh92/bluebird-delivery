<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\TempTripNotification;

class TempTripNotificationEntityTest extends TestCase
{
    use RefreshDatabase;

    public function test_temp_trip_notification_factory_creates_record()
    {
        $item = TempTripNotification::factory()->createQuietly();
        $this->assertDatabaseHas('temp_trip_notifications', ['id' => $item->id]);
    }

    public function test_temp_trip_notification_relationships()
    {
        $item = TempTripNotification::factory()->createQuietly();
        $this->assertNotNull($item->user);
    }
}
