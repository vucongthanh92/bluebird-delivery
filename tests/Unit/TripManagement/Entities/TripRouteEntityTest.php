<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\TripRoute;

class TripRouteEntityTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_creates_record()
    {
        $route = TripRoute::factory()->make(['coordinates' => null]);
        $this->assertNotNull($route);
        $this->assertNull($route->id);
    }

    public function test_relationships()
    {
        $route = TripRoute::factory()->make(['coordinates' => null]);
        $this->assertNotNull($route->tripRequest);
    }
}
