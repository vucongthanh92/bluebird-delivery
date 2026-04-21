<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Modules\PromotionManagement\Entities\BannerSetup;
use Modules\PromotionManagement\Entities\CouponSetup;
use Modules\PromotionManagement\Entities\DiscountSetup;

class PromotionEntityTest extends TestCase
{
    public function test_banner_setup_relations_and_casts()
    {
        $model = new BannerSetup();
        $this->assertNotNull($model->logs());

        $model->is_active = 1;
        $this->assertIsBool($model->is_active);
    }

    public function test_coupon_setup_relations_and_casts()
    {
        $model = new CouponSetup();
        $this->assertNotNull($model->zones());
        $this->assertNotNull($model->vehicleCategories());
        $this->assertNotNull($model->customerLevels());
        $this->assertNotNull($model->customers());
        $this->assertNotNull($model->logs());

        $model->category_coupon_type = [ALL];
        $this->assertIsArray($model->category_coupon_type);
    }

    public function test_discount_setup_relations_and_casts()
    {
        $model = new DiscountSetup();
        $this->assertNotNull($model->zones());
        $this->assertNotNull($model->vehicleCategories());
        $this->assertNotNull($model->customerLevels());
        $this->assertNotNull($model->customers());
        $this->assertNotNull($model->logs());

        $model->module_discount_type = [ALL];
        $this->assertIsArray($model->module_discount_type);
    }
}
