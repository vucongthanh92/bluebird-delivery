<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Modules\PromotionManagement\Repository\Eloquent\BannerSetupRepository;
use Modules\PromotionManagement\Repository\Eloquent\CouponSetupRepository;
use Modules\PromotionManagement\Repository\Eloquent\DiscountSetupRepository;
use Modules\PromotionManagement\Entities\BannerSetup;
use Modules\PromotionManagement\Entities\CouponSetup;
use Modules\PromotionManagement\Entities\DiscountSetup;
use Modules\UserManagement\Entities\User;

class PromotionRepositoryTest extends TestCase
{
    public function test_banner_repo_constructs()
    {
        $repo = new BannerSetupRepository(new BannerSetup());
        $this->assertInstanceOf(BannerSetupRepository::class, $repo);
    }

    public function test_coupon_repo_constructs()
    {
        $repo = new CouponSetupRepository(new CouponSetup(), new User());
        $this->assertInstanceOf(CouponSetupRepository::class, $repo);
    }

    public function test_discount_repo_constructs()
    {
        $repo = new DiscountSetupRepository(new DiscountSetup());
        $this->assertInstanceOf(DiscountSetupRepository::class, $repo);
    }
}
