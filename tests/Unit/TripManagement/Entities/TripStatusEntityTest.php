<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\TripStatus;

class TripStatusEntityTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_creates_record()
    {
        $status = TripStatus::factory()->create();
        $this->assertDatabaseHas('trip_status', ['id' => $status->id]);
    }

    public function test_relationships()
    {
        $status = TripStatus::factory()->create();
        $this->assertNotNull($status->tripRequest);
        $this->assertNotNull($status->customer);
    }

    public function test_table_name()
    {
        $status = new TripStatus();
        $this->assertEquals('trip_status', $status->getTable());
    }
}
