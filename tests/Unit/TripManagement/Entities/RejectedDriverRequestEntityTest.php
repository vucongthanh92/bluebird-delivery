<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\RejectedDriverRequest;

class RejectedDriverRequestEntityTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_creates_record()
    {
        $item = RejectedDriverRequest::factory()->create();
        $this->assertDatabaseHas('rejected_driver_requests', ['id' => $item->id]);
    }

    public function test_relationships()
    {
        $item = RejectedDriverRequest::factory()->create();
        $this->assertNotNull($item->user);
    }
}
