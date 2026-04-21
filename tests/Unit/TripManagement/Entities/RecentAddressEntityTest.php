<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\RecentAddress;

class RecentAddressEntityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * RECENT ADDRESS MODEL - FACTORY
     * ==========================================
     * 01. Test factory creates a Recent Address record
     * ==========================================
     */
    public function test_recent_addresses_factory_creates_record()
    {
        $address = RecentAddress::factory()->create();
        $this->assertDatabaseHas('recent_addresses', ['id' => $address->id]);
    }

    public function test_relationships()
    {
        $address = RecentAddress::factory()->create();
        $this->assertNotNull($address->customer);
        $this->assertNotNull($address->zone);
    }
}
