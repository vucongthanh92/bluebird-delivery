<?php

namespace Tests\Unit\TripManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\TripManagement\Entities\FareBidding;
use Modules\TripManagement\Entities\TripRequest;

class FareBiddingEntityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * FARE BIDDING MODEL - SCOPE OF IS NOT IGNORED
     * ==========================================
     * 01. Test scope of is not ignored returns only non-ignored fare biddings
     * ==========================================
     */
    public function test_scope_of_is_not_ignored()
    {
        $trip = TripRequest::factory()->create(['type' => 'ride_request', 'current_status' => 'pending']);

        FareBidding::factory()->create(['trip_request_id' => $trip->id, 'bid_fare' => 10, 'is_ignored' => 0]);
        FareBidding::factory()->create(['trip_request_id' => $trip->id, 'bid_fare' => 12, 'is_ignored' => 1]);

        $this->assertCount(1, FareBidding::query()->ofIsNotIgnored()->get());
    }


    /**
     * ==========================================
     * FARE BIDDING MODEL - SCOPE OF IS NOT IGNORED
     * ==========================================
     * 02. Test deleting a Fare Bidding creates log
     * ==========================================
     */
    public function test_deleted_creates_log()
    {
        $trip = TripRequest::factory()->create(['type' => 'ride_request', 'current_status' => 'pending']);
        $bid = FareBidding::factory()->create([
            'trip_request_id' => $trip->id,
            'driver_id' => 1,
            'customer_id' => 2,
            'bid_fare' => 10,
        ]);

        $bid->delete();

        $this->assertDatabaseCount('fare_bidding_logs', 1);
    }


    /**
     * ==========================================
     * FARE BIDDING MODEL - FACTORY
     * ==========================================
     * 03. Test factory creates a Fare Bidding record
     * ==========================================
     */
    public function test_factory_creates_record()
    {
        $bid = FareBidding::factory()->create();
        $this->assertDatabaseHas('fare_biddings', ['id' => $bid->id]);
    }


    /**
     * ==========================================
     * FARE BIDDING MODEL - FACTORY
     * ==========================================
     * 04. Test casts are applied correctly
     * ==========================================
     */
    public function test_casts_are_applied()
    {
        $bid = FareBidding::factory()->create([
            'bid_fare' => 10.5,
            'is_ignored' => 1,
        ]);

        $this->assertIsBool($bid->is_ignored);
    }
}
