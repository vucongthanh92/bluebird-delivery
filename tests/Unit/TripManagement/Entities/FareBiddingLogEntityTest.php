<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\FareBiddingLog;

class FareBiddingLogEntityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * FARE BIDDING LOG MODEL - FACTORY
     * ==========================================
     * 01. Test factory creates a Fare Bidding Log record
     * ==========================================
     */
    public function test_factory_creates_record()
    {
        $log = FareBiddingLog::factory()->create();
        $this->assertDatabaseHas('fare_bidding_logs', ['id' => $log->id]);
    }


    /**
     * ==========================================
     * FARE BIDDING LOG MODEL - FACTORY
     * ==========================================
     * 02. Test casts are applied correctly
     * ==========================================
     */
    public function test_casts_are_applied()
    {
        $log = FareBiddingLog::factory()->create([
            'bid_fare' => 10.5,
            'is_ignored' => 1,
        ]);

        $this->assertIsBool($log->is_ignored);
        $this->assertIsFloat($log->bid_fare);
    }
}
