<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Mockery;
use Modules\PromotionManagement\Service\CouponSetupVehicleCategoryService;
use App\Repository\EloquentRepositoryInterface;

class CouponSetupVehicleCategoryServiceTest extends TestCase
{
    private $repo;
    private CouponSetupVehicleCategoryService $service;

    // Note: setUp method is defined in each test class to initialize the service with a mocked repository.
    // This allows us to test the service methods without relying on the actual database or repository implementation.
    public function setUp(): void
    {
        parent::setUp();
        $this->repo    = Mockery::mock(EloquentRepositoryInterface::class);
        $this->service = new CouponSetupVehicleCategoryService($this->repo);
    }

    /**
     * ==========================================
     * COUPON SETUP VEHICLE CATEGORY SERVICE - CREATE
     * ==========================================
     * 01. Test create calls the repository create method
     * ==========================================
     */
    public function test_create_calls_repo_create()
    {
        $this->repo->shouldReceive('create')->once();

        $this->service->create([
            'banner_title'     => 'Title',
            'short_desc'       => 'Desc',
            'time_period'      => ALL_TIME,
            'redirect_link'    => 'in_app',
            'banner_image'     => \Illuminate\Http\UploadedFile::fake()->image('test.png'),
            'display_position' => 'top',
            'banner_group'     => null,
            'start_date'       => null,
            'end_date'         => null,
        ]);

        $this->assertTrue(true);
    }

    /**
     * ==========================================
     * COUPON SETUP VEHICLE CATEGORY SERVICE - INSTANTIATION
     * ==========================================
     * 02. Test service can be instantiated
     * ==========================================
     */
    public function test_service_can_be_instantiated()
    {
        $this->assertInstanceOf(CouponSetupVehicleCategoryService::class, $this->service);
    }
}
