<?php

namespace Tests\Unit\PromotionManagement\Entities;

use Tests\TestCase;
use Modules\PromotionManagement\Entities\AppliedCoupon;

class AppliedCouponEntityTest extends TestCase
{
    /**
     * ==========================================
     * APPLIED COUPON MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 01. Test AppliedCoupon has expected fillable attributes
     * ==========================================
     */
    public function test_fillable_attributes()
    {
        $model = new AppliedCoupon();
        $this->assertEquals(['user_id', 'coupon_setup_id'], $model->getFillable());
    }

    /**
     * ==========================================
     * APPLIED COUPON MODEL - RELATIONS
     * ==========================================
     * 02. Test AppliedCoupon has user and coupon relations
     * ==========================================
     */
    public function test_relations_are_not_null()
    {
        $model = new AppliedCoupon();
        $this->assertNotNull($model->user());
        $this->assertNotNull($model->coupon());
    }
}
