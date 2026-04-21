<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\TripRequestTime;

class TripRequestTimeEntityTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_creates_record()
    {
        $time = TripRequestTime::factory()->create();
        $this->assertDatabaseHas('trip_request_times', ['id' => $time->id]);
    }

    public function test_casts_are_applied()
    {
        $time = TripRequestTime::factory()->create(['estimated_time' => 5.5]);
        $this->assertIsFloat($time->estimated_time);
    }
}
