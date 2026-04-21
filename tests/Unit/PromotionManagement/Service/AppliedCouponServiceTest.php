<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Mockery;
use Modules\PromotionManagement\Service\AppliedCouponService;
use Modules\PromotionManagement\Repository\AppliedCouponRepositoryInterface;

class AppliedCouponServiceTest extends TestCase
{
    /**
     * ==========================================
     * APPLIED COUPON SERVICE - INSTANTIATION
     * ==========================================
     * 01. Test AppliedCouponService can be instantiated with repository
     * ==========================================
     */
    public function test_service_can_be_instantiated()
    {
        $repo    = Mockery::mock(AppliedCouponRepositoryInterface::class);
        $service = new AppliedCouponService($repo);
        $this->assertInstanceOf(AppliedCouponService::class, $service);
    }

    /**
     * ==========================================
     * APPLIED COUPON SERVICE - findOne delegation
     * ==========================================
     * 02. Test findOne delegates to repository
     * ==========================================
     */
    public function test_find_one_delegates_to_repo()
    {
        $repo = Mockery::mock(AppliedCouponRepositoryInterface::class);
        $repo->shouldReceive('findOne')->once()->andReturn(null);

        $service = new AppliedCouponService($repo);
        $result  = $service->findOne(999);
        $this->assertNull($result);
    }
}
