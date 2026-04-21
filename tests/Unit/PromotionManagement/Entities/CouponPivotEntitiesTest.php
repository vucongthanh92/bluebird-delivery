<?php

namespace Tests\Unit\PromotionManagement\Entities;

use Tests\TestCase;
use Modules\PromotionManagement\Entities\CouponSetupVehicleCategory;
use Modules\PromotionManagement\Entities\CustomerCouponSetup;
use Modules\PromotionManagement\Entities\CustomerLevelCouponSetup;
use Modules\PromotionManagement\Entities\VehicleCategoryCouponSetup;
use Modules\PromotionManagement\Entities\ZoneCouponSetup;

class CouponPivotEntitiesTest extends TestCase
{
    /**
     * ==========================================
     * COUPON SETUP VEHICLE CATEGORY - FILLABLE
     * ==========================================
     * 01. Test CouponSetupVehicleCategory fillable attributes
     * ==========================================
     */
    public function test_coupon_setup_vehicle_category_fillable()
    {
        $model = new CouponSetupVehicleCategory();
        $this->assertContains('coupon_setup_id', $model->getFillable());
        $this->assertContains('vehicle_category_id', $model->getFillable());
    }

    /**
     * ==========================================
     * CUSTOMER COUPON SETUP - FILLABLE AND CASTS
     * ==========================================
     * 02. Test CustomerCouponSetup fillable and casts
     * ==========================================
     */
    public function test_customer_coupon_setup_fillable_and_casts()
    {
        $model = new CustomerCouponSetup();
        $this->assertContains('user_id', $model->getFillable());
        $this->assertContains('limit_per_user', $model->getFillable());

        $model->limit_per_user = '3';
        $this->assertIsInt($model->limit_per_user);
    }

    /**
     * ==========================================
     * CUSTOMER COUPON SETUP - RELATIONS
     * ==========================================
     * 03. Test CustomerCouponSetup has user and coupon relations
     * ==========================================
     */
    public function test_customer_coupon_setup_relations()
    {
        $model = new CustomerCouponSetup();
        $this->assertNotNull($model->user());
        $this->assertNotNull($model->coupon());
    }

    /**
     * ==========================================
     * CUSTOMER LEVEL COUPON SETUP - FILLABLE
     * ==========================================
     * 04. Test CustomerLevelCouponSetup fillable attributes
     * ==========================================
     */
    public function test_customer_level_coupon_setup_fillable()
    {
        $model = new CustomerLevelCouponSetup();
        $this->assertContains('user_level_id', $model->getFillable());
    }

    /**
     * ==========================================
     * CUSTOMER LEVEL COUPON SETUP - RELATIONS
     * ==========================================
     * 05. Test CustomerLevelCouponSetup has userLevel and coupon relations
     * ==========================================
     */
    public function test_customer_level_coupon_setup_relations()
    {
        $model = new CustomerLevelCouponSetup();
        $this->assertNotNull($model->userLevel());
        $this->assertNotNull($model->coupon());
    }

    /**
     * ==========================================
     * VEHICLE CATEGORY COUPON SETUP - FILLABLE
     * ==========================================
     * 06. Test VehicleCategoryCouponSetup fillable attributes
     * ==========================================
     */
    public function test_vehicle_category_coupon_setup_fillable()
    {
        $model = new VehicleCategoryCouponSetup();
        $this->assertContains('vehicle_category_id', $model->getFillable());
    }

    /**
     * ==========================================
     * VEHICLE CATEGORY COUPON SETUP - RELATIONS
     * ==========================================
     * 07. Test VehicleCategoryCouponSetup has vehicleCategory and coupon relations
     * ==========================================
     */
    public function test_vehicle_category_coupon_setup_relations()
    {
        $model = new VehicleCategoryCouponSetup();
        $this->assertNotNull($model->vehicleCategory());
        $this->assertNotNull($model->coupon());
    }

    /**
     * ==========================================
     * ZONE COUPON SETUP - FILLABLE
     * ==========================================
     * 08. Test ZoneCouponSetup fillable attributes
     * ==========================================
     */
    public function test_zone_coupon_setup_fillable()
    {
        $model = new ZoneCouponSetup();
        $this->assertContains('zone_id', $model->getFillable());
        $this->assertContains('coupon_setup_id', $model->getFillable());
    }

    /**
     * ==========================================
     * ZONE COUPON SETUP - RELATIONS
     * ==========================================
     * 09. Test ZoneCouponSetup has zone and coupon relations
     * ==========================================
     */
    public function test_zone_coupon_setup_relations()
    {
        $model = new ZoneCouponSetup();
        $this->assertNotNull($model->zone());
        $this->assertNotNull($model->coupon());
    }
}
