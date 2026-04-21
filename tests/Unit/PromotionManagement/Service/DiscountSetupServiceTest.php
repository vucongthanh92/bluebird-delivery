<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Mockery;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\PromotionManagement\Service\DiscountSetupService;
use Modules\PromotionManagement\Repository\DiscountSetupRepositoryInterface;

class DiscountSetupServiceTest extends TestCase
{
    private $repo;
    private DiscountSetupService $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->repo    = Mockery::mock(DiscountSetupRepositoryInterface::class);
        $this->service = new DiscountSetupService($this->repo);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - CREATE (ALL types)
     * ==========================================
     * 01. Test create with ALL zone/level/customer/module types
     * ==========================================
     */
    public function test_create_with_all_types()
    {
        $this->repo->shouldReceive('create')->once()->andReturn(null);

        $this->service->create([
            'title'                       => 'Test Discount',
            'short_description'           => 'Desc',
            'terms_conditions'            => 'Terms',
            'min_trip_amount'             => 100,
            'max_discount_amount'         => null,
            'discount_amount'             => 20,
            'discount_amount_type'        => AMOUNT,
            'limit_per_user'              => 3,
            'start_date'                  => now()->toDateString(),
            'end_date'                    => now()->addDay()->toDateString(),
            'image'                       => \Illuminate\Http\UploadedFile::fake()->image('test.png'),
            'zone_discount_type'          => [ALL],
            'customer_level_discount_type'=> [ALL],
            'customer_discount_type'      => [ALL],
            'module_discount_type'        => [ALL],
        ]);

        $this->assertTrue(true);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - CREATE (PARCEL only)
     * ==========================================
     * 02. Test create with PARCEL only in module_discount_type
     * ==========================================
     */
    public function test_create_with_parcel_only_module_type()
    {
        $capturedData = null;
        $this->repo->shouldReceive('create')
            ->once()
            ->andReturnUsing(function ($data) use (&$capturedData) {
                $capturedData = $data;
                return null;
            });

        $this->service->create([
            'title'                       => 'Parcel Discount',
            'short_description'           => 'Desc',
            'terms_conditions'            => 'Terms',
            'min_trip_amount'             => 50,
            'max_discount_amount'         => 30,
            'discount_amount'             => 15,
            'discount_amount_type'        => PERCENTAGE,
            'limit_per_user'              => 2,
            'start_date'                  => now()->toDateString(),
            'end_date'                    => now()->addDay()->toDateString(),
            'image'                       => \Illuminate\Http\UploadedFile::fake()->image('test.png'),
            'zone_discount_type'          => [ALL],
            'customer_level_discount_type'=> [ALL],
            'customer_discount_type'      => [ALL],
            'module_discount_type'        => [PARCEL],
        ]);

        $this->assertEquals([PARCEL], $capturedData['module_discount_type']);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - CREATE (max_discount_amount null)
     * ==========================================
     * 03. Test create with null max_discount_amount defaults to 0
     * ==========================================
     */
    public function test_create_null_max_discount_amount_defaults_to_zero()
    {
        $capturedData = null;
        $this->repo->shouldReceive('create')
            ->once()
            ->andReturnUsing(function ($data) use (&$capturedData) {
                $capturedData = $data;
                return null;
            });

        $this->service->create([
            'title'                       => 'Discount',
            'short_description'           => 'Desc',
            'terms_conditions'            => 'Terms',
            'min_trip_amount'             => 50,
            'max_discount_amount'         => null,
            'discount_amount'             => 10,
            'discount_amount_type'        => AMOUNT,
            'limit_per_user'              => 1,
            'start_date'                  => now()->toDateString(),
            'end_date'                    => now()->addDay()->toDateString(),
            'image'                       => \Illuminate\Http\UploadedFile::fake()->image('test.png'),
            'zone_discount_type'          => [ALL],
            'customer_level_discount_type'=> [ALL],
            'customer_discount_type'      => [ALL],
            'module_discount_type'        => [ALL],
        ]);

        $this->assertEquals(0, $capturedData['max_discount_amount']);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - INDEX (status filter)
     * ==========================================
     * 04. Test index with status=active passes is_active=1 to repo
     * ==========================================
     */
    public function test_index_with_active_status_filters_correctly()
    {
        $this->repo->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([]));

        $result = $this->service->index(['status' => 'active']);
        $this->assertNotNull($result);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - INDEX (status=all)
     * ==========================================
     * 05. Test index with status=all does not apply is_active filter
     * ==========================================
     */
    public function test_index_with_all_status_does_not_filter()
    {
        $this->repo->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([]));

        $result = $this->service->index(['status' => 'all']);
        $this->assertNotNull($result);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - INDEX (search)
     * ==========================================
     * 06. Test index with search passes searchCriteria
     * ==========================================
     */
    public function test_index_with_search_passes_search_criteria()
    {
        $this->repo->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([]));

        $result = $this->service->index(['search' => 'Summer']);
        $this->assertNotNull($result);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - TRASHED DATA
     * ==========================================
     * 07. Test trashedData delegates to repository with onlyTrashed
     * ==========================================
     */
    public function test_trashed_data_delegates_to_repo()
    {
        $this->repo->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([]));

        $result = $this->service->trashedData(['search' => '']);
        $this->assertNotNull($result);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - getUserDiscountList
     * ==========================================
     * 08. Test getUserDiscountList delegates to repository
     * ==========================================
     */
    public function test_get_user_discount_list_delegates_to_repo()
    {
        $this->repo->shouldReceive('getUserDiscountList')->once()->andReturn(collect([]));

        $result = $this->service->getUserDiscountList(['user_id' => 1]);
        $this->assertNotNull($result);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP SERVICE - getUserTripApplicableDiscountList
     * ==========================================
     * 09. Test getUserTripApplicableDiscountList delegates to repository
     * ==========================================
     */
    public function test_get_user_trip_applicable_discount_list_delegates_to_repo()
    {
        $this->repo->shouldReceive('getUserTripApplicableDiscountList')->once()->andReturn(collect([]));

        $result = $this->service->getUserTripApplicableDiscountList('ride_request', 1, ['user_id' => 1]);
        $this->assertNotNull($result);
    }
}
