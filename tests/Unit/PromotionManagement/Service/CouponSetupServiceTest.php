<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Mockery;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\PromotionManagement\Service\CouponSetupService;
use Modules\PromotionManagement\Repository\CouponSetupRepositoryInterface;
use Modules\TripManagement\Repository\TripRequestRepositoryInterface;

class CouponSetupServiceTest extends TestCase
{
    private $couponRepo;
    private $tripRepo;
    private CouponSetupService $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->couponRepo = Mockery::mock(CouponSetupRepositoryInterface::class);
        $this->tripRepo   = Mockery::mock(TripRequestRepositoryInterface::class);
        $this->service    = new CouponSetupService($this->couponRepo, $this->tripRepo);
    }

    /**
     * ==========================================
     * COUPON SETUP SERVICE - CREATE (ALL types)
     * ==========================================
     * 01. Test create with ALL zone/level/customer/category types
     * ==========================================
     */
    public function test_create_coupon_with_all_types()
    {
        $this->couponRepo->shouldReceive('create')->once()->andReturn(null);

        $this->service->create([
            'coupon_title'                => 'Test',
            'short_desc'                  => 'Desc',
            'minimum_trip_amount'         => 50,
            'max_coupon_amount'           => null,
            'coupon'                      => 10,
            'coupon_code'                 => 'TEST10',
            'coupon_type'                 => 'default',
            'amount_type'                 => AMOUNT,
            'limit_same_user'             => 3,
            'start_date'                  => now()->toDateString(),
            'end_date'                    => now()->addDay()->toDateString(),
            'zone_coupon_type'            => [ALL],
            'customer_level_coupon_type'  => [ALL],
            'customer_coupon_type'        => [ALL],
            'category_coupon_type'        => [ALL],
        ]);

        $this->assertTrue(true);
    }

    /**
     * ==========================================
     * COUPON SETUP SERVICE - CREATE (first_trip type)
     * ==========================================
     * 02. Test create with first_trip coupon_type sets min_trip_amount = 0
     * ==========================================
     */
    public function test_create_coupon_first_trip_sets_min_trip_amount_to_zero()
    {
        $capturedData = null;
        $this->couponRepo->shouldReceive('create')
            ->once()
            ->andReturnUsing(function ($data) use (&$capturedData) {
                $capturedData = $data;
                return null;
            });

        $this->service->create([
            'coupon_title'               => 'First Trip',
            'short_desc'                 => 'Desc',
            'minimum_trip_amount'        => 100,
            'max_coupon_amount'          => null,
            'coupon'                     => 10,
            'coupon_code'                => 'FIRST',
            'coupon_type'                => 'first_trip',
            'amount_type'                => AMOUNT,
            'limit_same_user'            => 1,
            'start_date'                 => now()->toDateString(),
            'end_date'                   => now()->addDay()->toDateString(),
            'zone_coupon_type'           => [ALL],
            'customer_level_coupon_type' => [ALL],
            'customer_coupon_type'       => [ALL],
            'category_coupon_type'       => [ALL],
        ]);

        $this->assertEquals(0, $capturedData['min_trip_amount']);
    }

    /**
     * ==========================================
     * COUPON SETUP SERVICE - CREATE (PARCEL only)
     * ==========================================
     * 03. Test create with only PARCEL in category_coupon_type
     * ==========================================
     */
    public function test_create_coupon_with_parcel_only_category()
    {
        $this->couponRepo->shouldReceive('create')->once()->andReturn(null);

        $this->service->create([
            'coupon_title'               => 'Parcel',
            'short_desc'                 => 'Desc',
            'minimum_trip_amount'        => 50,
            'max_coupon_amount'          => 20,
            'coupon'                     => 10,
            'coupon_code'                => 'PARCEL10',
            'coupon_type'                => 'default',
            'amount_type'                => AMOUNT,
            'limit_same_user'            => 5,
            'start_date'                 => now()->toDateString(),
            'end_date'                   => now()->addDay()->toDateString(),
            'zone_coupon_type'           => [ALL],
            'customer_level_coupon_type' => [ALL],
            'customer_coupon_type'       => [ALL],
            'category_coupon_type'       => [PARCEL],
        ]);

        $this->assertTrue(true);
    }

    /**
     * ==========================================
     * COUPON SETUP SERVICE - getCardValues
     * ==========================================
     * 04. Test getCardValues returns expected keys
     * ==========================================
     */
    public function test_get_card_values_returns_expected_keys()
    {
        $trips = new EloquentCollection([
            (object)['coupon_amount' => 10],
            (object)['coupon_amount' => 20],
        ]);
        $this->couponRepo->shouldReceive('fetchCouponDataCount')->once()->andReturn(5);
        $this->tripRepo->shouldReceive('fetchTripData')->once()->andReturn($trips);

        $result = $this->service->getCardValues([]);

        $this->assertArrayHasKey('total_coupon_amount', $result);
        $this->assertArrayHasKey('total_active', $result);
        $this->assertEquals(30, $result['total_coupon_amount']);
        $this->assertEquals(5, $result['total_active']);
    }

    /**
     * ==========================================
     * COUPON SETUP SERVICE - getUserCouponList
     * ==========================================
     * 05. Test getUserCouponList delegates to repository
     * ==========================================
     */
    public function test_get_user_coupon_list_delegates_to_repo()
    {
        $this->couponRepo->shouldReceive('getUserCouponList')->once()->andReturn(collect([]));

        $result = $this->service->getUserCouponList(['user_id' => 1], 10, 0);
        $this->assertNotNull($result);
    }

    /**
     * ==========================================
     * COUPON SETUP SERVICE - getAppliedCoupon
     * ==========================================
     * 06. Test getAppliedCoupon delegates to repository
     * ==========================================
     */
    public function test_get_applied_coupon_delegates_to_repo()
    {
        $this->couponRepo->shouldReceive('getAppliedCoupon')->once()->andReturn(null);

        $result = $this->service->getAppliedCoupon('ride_request', 1, ['user_id' => 1]);
        $this->assertNull($result);
    }
}
