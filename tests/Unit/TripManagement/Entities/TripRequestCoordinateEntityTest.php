<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\TripRequestCoordinate;

class TripRequestCoordinateEntityTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_creates_record()
    {
        $coord = TripRequestCoordinate::factory()->create();
        $this->assertDatabaseHas('trip_request_coordinates', ['id' => $coord->id]);
    }

    public function test_casts_are_applied()
    {
        $coord = TripRequestCoordinate::factory()->create();
        $this->assertIsArray($coord->intermediate_coordinates);
        $this->assertIsArray($coord->intermediate_addresses);
        $this->assertIsBool($coord->is_reached_destination);
    }

    public function test_relationships()
    {
        $coord = TripRequestCoordinate::factory()->create();
        $this->assertNotNull($coord->tripRequest);
    }
}
