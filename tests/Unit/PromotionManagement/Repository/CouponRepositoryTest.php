<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Modules\PromotionManagement\Entities\CouponSetup;
use Modules\PromotionManagement\Repositories\CouponRepository;
use Modules\TripManagement\Entities\TripRequest;
use Modules\VehicleManagement\Entities\VehicleCategory;
use Database\Factories\UserFactory;

class CouponRepositoryTest extends TestCase
{
    protected CouponRepository $repository;

    // Set up the repository and login as admin before each test
    public function setUp(): void
    {
        parent::setUp();
        $this->repository = new CouponRepository(new CouponSetup(), new TripRequest());

        // Login as admin for permission
        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }

    // Helper method to create a coupon for testing
    private function createCoupon(array $overrides = []): CouponSetup
    {
        $data = [
            'name' => 'Coupon ' . Str::random(6),
            'description' => 'Desc',
            'min_trip_amount' => 0,
            'max_coupon_amount' => 100,
            'coupon' => 10,
            'amount_type' => 'percentage',
            'coupon_type' => 'default',
            'coupon_code' => Str::upper(Str::random(8)),
            'limit' => 1,
            'start_date' => Carbon::today()->subDay()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
            'rules' => 'rules',
            'total_used' => 0,
            'total_amount' => 0,
            'is_active' => 1,
        ];

        return CouponSetup::query()->create(array_merge($data, $overrides));
    }

    // Helper method to create a trip for testing
    private function createTrip(array $overrides = []): TripRequest
    {
        $data = [
            'ref_id' => 'TRIP-' . Str::random(6),
            'estimated_fare' => 10,
            'estimated_distance' => 2.5,
            'payment_status' => 'unpaid',
            'current_status' => 'pending',
            'type' => 'ride_request',
        ];

        return TripRequest::query()->create(array_merge($data, $overrides));
    }

    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 01. Test get filters by search and returns paginator
     * ==========================================
     */
    public function test_get_filters_by_search_and_returns_paginator(): void
    {
        $this->createCoupon(['name' => 'Winter Coupon']);
        $this->createCoupon(['name' => 'Summer Coupon']);

        $result = $this->repository->get(
            limit: 10,
            offset: 1,
            dynamic_page: false,
            attributes: ['search' => 'Winter']
        );

        $this->assertCount(1, $result->items());
        $this->assertSame('Winter Coupon', $result->items()[0]->name);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 02. Test get by returns model
     * ==========================================
     */
    public function test_coupon_get_by_returns_model(): void
    {
        $coupon = $this->createCoupon();
        $found = $this->repository->getBy(column: 'id', value: $coupon->id);

        // Ensure categories relationship is loaded
        $this->assertInstanceOf(CouponSetup::class, $found);
        $this->assertSame($coupon->name, $found->name);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 03. Test store creates coupon and attaches categories
     * ==========================================
     */
    public function test_coupon_store_creates_coupon_and_attaches_categories(): void
    {
        $category = VehicleCategory::query()->create([
            'name' => 'Category ' . Str::random(6),
            'description' => 'Desc',
            'image' => 'cat.png',
            'type' => 'car',
            'is_active' => 1,
        ]);

        $created = $this->repository->store([
            'coupon_title' => 'First Trip Coupon',
            'short_desc' => 'Desc',
            'user_id' => null,
            'user_level_id' => null,
            'minimum_trip_amount' => 50,
            'max_coupon_amount' => 100,
            'coupon' => 10,
            'coupon_code' => Str::upper(Str::random(8)),
            'coupon_type' => 'first_trip',
            'amount_type' => 'percentage',
            'limit_same_user' => 1,
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
            'coupon_rules' => 'Rules',
            'categories' => [$category->id],
        ]);

        $this->assertInstanceOf(CouponSetup::class, $created);
        $this->assertDatabaseHas('coupon_setups', [
            'id' => $created->id,
            'name' => 'First Trip Coupon',
        ]);
        $this->assertSame(0.0, (float) $created->min_trip_amount);
        $this->assertSame(1, $created->categories()->count());
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 04. Test update updates fields
     * ==========================================
     */
    public function test_coupon_update_updates_fields(): void
    {
        $coupon = $this->createCoupon(['coupon_type' => 'default', 'min_trip_amount' => 10]);

        $updated = $this->repository->update([
            'coupon_title' => 'Updated Coupon',
            'short_desc' => 'Updated desc',
            'minimum_trip_amount' => 20,
            'max_coupon_amount' => 80,
            'coupon' => 15,
            'coupon_type' => 'default',
            'amount_type' => 'fixed',
            'limit_same_user' => 2,
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->addDays(5)->toDateString(),
        ], $coupon->id);

        $updated->refresh();

        $this->assertSame('Updated Coupon', $updated->name);
        $this->assertSame('Updated desc', $updated->description);
        $this->assertSame(20.0, (float) $updated->min_trip_amount);
        $this->assertSame(80.0, (float) $updated->max_coupon_amount);
        $this->assertSame(15.0, (float) $updated->coupon);
        $this->assertSame('fixed', $updated->amount_type);
        $this->assertSame(2, $updated->limit);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 05. Test update status updates is_active
     * ==========================================
     */
    public function test_update_status_updates_is_active(): void
    {
        $coupon = $this->createCoupon(['is_active' => 1]);

        $updated = $this->repository->update(['status' => 0], $coupon->id);

        $this->assertSame(0, $updated->fresh()->is_active);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 06. Test destroy soft deletes coupon
     * ==========================================
     */
    public function test_coupon_destroy_soft_deletes_coupon(): void
    {
        $coupon = $this->createCoupon();
        $deleted = $this->repository->destroy($coupon->id);

        $this->assertSame($coupon->name, $deleted->name);
        $this->assertSoftDeleted('coupon_setups', ['id' => $coupon->id]);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 07. Test download returns calculated fields
     * ==========================================
     */
    public function test_download_returns_calculated_fields(): void
    {
        $this->createCoupon([
            'name' => 'Download Coupon',
            'start_date' => '2024-01-01',
            'end_date' => '2024-01-11',
            'total_used' => 2,
            'total_amount' => 10,
        ]);

        $result = $this->repository->download([
            'search' => 'Download',
        ]);

        $this->assertCount(1, $result);
        $row = $result->first();
        $this->assertSame(10, (int) $row->duration_in_days);
        $this->assertSame(5.0, (float) $row->avg_amount);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 08. Test get analytics for this week returns expected data
     * ==========================================
     */
    public function test_get_analytics_for_this_week_returns_expected_data(): void
    {
        Carbon::setTestNow(Carbon::parse('2024-01-01 10:00:00'));

        $this->createTrip([
            'coupon_amount' => 5,
            'created_at' => Carbon::parse('2024-01-01 09:00:00'),
        ]);
        $this->createTrip([
            'coupon_amount' => 7,
            'created_at' => Carbon::parse('2024-01-02 09:00:00'),
        ]);

        [$labels, $data] = $this->repository->getAnalytics(THIS_WEEK);

        $this->assertCount(7, $labels);
        $this->assertSame(5.0, (float) $data[1]);
        $this->assertSame(7.0, (float) $data[2]);

        Carbon::setTestNow();
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 09. Test get card values this week returns expected values
     * ==========================================
     */
    public function test_get_card_values_this_week_returns_expected_values(): void
    {
        Carbon::setTestNow(Carbon::parse('2024-01-01 10:00:00'));

        $this->createCoupon([
            'name' => 'Active Coupon',
            'start_date' => '2023-12-31',
            'end_date' => '2024-01-10',
        ]);
        $this->createCoupon([
            'name' => 'Inactive Coupon',
            'start_date' => '2024-01-01',
            'end_date' => '2024-01-03',
        ]);

        $this->createTrip([
            'coupon_amount' => 4,
            'created_at' => Carbon::parse('2024-01-02 10:00:00'),
        ]);
        $this->createTrip([
            'coupon_amount' => 6,
            'created_at' => Carbon::parse('2024-01-04 12:00:00'),
        ]);

        $data = $this->repository->getCardValues(THIS_WEEK);

        $this->assertSame(10.0, (float) $data['total_coupon_amount']);
        $this->assertSame(2, $data['total_active']);
        $this->assertSame(1, $data['total_inactive']);
        $this->assertSame(5.0, (float) $data['average_coupon_amount']);

        Carbon::setTestNow();
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 10. Test get applied coupon returns matching coupon
     * ==========================================
     */
    public function test_get_applied_coupon_returns_matching_coupon(): void
    {
        $coupon = $this->createCoupon([
            'coupon_code' => 'CODE123',
            'min_trip_amount' => 5,
            'start_date' => Carbon::today()->subDay()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
            'is_active' => 1,
        ]);

        $found = $this->repository->getAppliedCoupon([
            'coupon_code' => 'CODE123',
            'fare' => 10,
            'date' => Carbon::today()->toDateString(),
        ]);

        $this->assertInstanceOf(CouponSetup::class, $found);
        $this->assertSame($coupon->name, $found->name);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 11. Test trashed returns soft deleted coupons
     * ==========================================
     */
    public function test_remove_coupon_usage_decrements_usage(): void
    {
        $coupon = $this->createCoupon([
            'total_used' => 3,
            'total_amount' => 30,
        ]);

        $updated = $this->repository->removeCouponUsage([
            'id' => $coupon->id,
            'amount' => 10,
        ]);

        $updated->refresh();

        $this->assertSame(2.0, (float) $updated->total_used);
        $this->assertSame(20.0, (float) $updated->total_amount);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 12. Test trashed returns soft deleted coupons
     * ==========================================
     */
    public function test_trashed_returns_soft_deleted_coupons(): void
    {
        $coupon = $this->createCoupon(['name' => 'Trashed Coupon']);
        $coupon->delete();

        $result = $this->repository->trashed(['search' => 'Trashed']);

        $this->assertCount(1, $result->items());
        $this->assertSame('Trashed Coupon', $result->items()[0]->name);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 13. Test restore restores soft deleted coupon
     * ==========================================
     */
    public function test_restore_restores_soft_deleted_coupon(): void
    {
        $coupon = $this->createCoupon(['name' => 'Restore Coupon']);
        $coupon->delete();

        $restored = $this->repository->restore($coupon->id);

        $this->assertTrue($restored);
        $this->assertDatabaseHas('coupon_setups', [
            'id' => $coupon->id,
            'deleted_at' => null,
        ]);
    }


    /**
     * ==========================================
     * CouponRepositoryTest - CouponRepository
     * ==========================================
     * 14. Test permanent delete removes coupon
     * ==========================================
     */
    public function test_permanent_delete_removes_coupon(): void
    {
        $coupon = $this->createCoupon(['name' => 'Permanent Coupon']);
        $coupon->delete();

        $deleted = $this->repository->permanentDelete($coupon->id);

        $this->assertSame($coupon->name, $deleted->name);
        $this->assertDatabaseMissing('coupon_setups', ['id' => $coupon->id]);
    }

    public function test_user_coupon_list_returns_paginated_coupons(): void
    {
        $this->createCoupon([
            'name' => 'User Coupon',
            'user_id' => 'all',
            'is_active' => 1,
            'start_date' => Carbon::today()->subDay()->toDateString(),
            'end_date' => Carbon::today()->addDay()->toDateString(),
        ]);

        $result = $this->repository->userCouponList([
            'user_id' => (string) Str::uuid(),
            'level_id' => (string) Str::uuid(),
            'is_active' => 1,
            'date' => Carbon::today()->toDateString(),
            'limit' => 10,
            'offset' => 1,
        ]);

        $this->assertCount(1, $result->items());
        $this->assertSame('User Coupon', $result->items()[0]->name);
    }
}
