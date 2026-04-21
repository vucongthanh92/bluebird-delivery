<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\TripRequestFee;

class TripRequestFeeEntityTest extends TestCase
{
    use RefreshDatabase;

    public function test_factory_creates_record()
    {
        $fee = TripRequestFee::factory()->create();
        $this->assertDatabaseHas('trip_request_fees', ['id' => $fee->id]);
    }

    public function test_casts_are_applied()
    {
        $fee = TripRequestFee::factory()->create(['vat_tax' => 2.5]);
        $this->assertIsFloat($fee->vat_tax);
    }

    public function test_relationships()
    {
        $fee = TripRequestFee::factory()->create();
        $this->assertNotNull($fee->tripRequest);
    }
}
