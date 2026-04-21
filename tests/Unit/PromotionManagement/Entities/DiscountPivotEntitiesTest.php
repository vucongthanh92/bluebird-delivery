<?php

namespace Tests\Unit\PromotionManagement\Entities;

use Tests\TestCase;
use Modules\PromotionManagement\Entities\CustomerDiscountSetup;
use Modules\PromotionManagement\Entities\CustomerLevelDiscountSetup;
use Modules\PromotionManagement\Entities\VehicleCategoryDiscountSetup;
use Modules\PromotionManagement\Entities\ZoneDiscountSetup;

class DiscountPivotEntitiesTest extends TestCase
{
    /**
     * ==========================================
     * CUSTOMER DISCOUNT SETUP - FILLABLE AND CASTS
     * ==========================================
     * 01. Test CustomerDiscountSetup fillable and casts
     * ==========================================
     */
    public function test_customer_discount_setup_fillable_and_casts()
    {
        $model = new CustomerDiscountSetup();
        $this->assertContains('user_id', $model->getFillable());
        $this->assertContains('discount_setup_id', $model->getFillable());

        $model->limit_per_user = '5';
        $this->assertIsInt($model->limit_per_user);
    }

    /**
     * ==========================================
     * CUSTOMER DISCOUNT SETUP - RELATIONS
     * ==========================================
     * 02. Test CustomerDiscountSetup has user and discount relations
     * ==========================================
     */
    public function test_customer_discount_setup_relations()
    {
        $model = new CustomerDiscountSetup();
        $this->assertNotNull($model->user());
        $this->assertNotNull($model->discount());
    }

    /**
     * ==========================================
     * CUSTOMER LEVEL DISCOUNT SETUP - FILLABLE
     * ==========================================
     * 03. Test CustomerLevelDiscountSetup fillable attributes
     * ==========================================
     */
    public function test_customer_level_discount_setup_fillable()
    {
        $model = new CustomerLevelDiscountSetup();
        $this->assertContains('user_level_id', $model->getFillable());
        $this->assertContains('discount_setup_id', $model->getFillable());
    }

    /**
     * ==========================================
     * CUSTOMER LEVEL DISCOUNT SETUP - RELATIONS
     * ==========================================
     * 04. Test CustomerLevelDiscountSetup has userLevel and discount relations
     * ==========================================
     */
    public function test_customer_level_discount_setup_relations()
    {
        $model = new CustomerLevelDiscountSetup();
        $this->assertNotNull($model->userLevel());
        $this->assertNotNull($model->discount());
    }

    /**
     * ==========================================
     * VEHICLE CATEGORY DISCOUNT SETUP - FILLABLE
     * ==========================================
     * 05. Test VehicleCategoryDiscountSetup fillable attributes
     * ==========================================
     */
    public function test_vehicle_category_discount_setup_fillable()
    {
        $model = new VehicleCategoryDiscountSetup();
        $this->assertContains('vehicle_category_id', $model->getFillable());
        $this->assertContains('discount_setup_id', $model->getFillable());
    }

    /**
     * ==========================================
     * VEHICLE CATEGORY DISCOUNT SETUP - RELATIONS
     * ==========================================
     * 06. Test VehicleCategoryDiscountSetup has vehicleCategory and discount relations
     * ==========================================
     */
    public function test_vehicle_category_discount_setup_relations()
    {
        $model = new VehicleCategoryDiscountSetup();
        $this->assertNotNull($model->vehicleCategory());
        $this->assertNotNull($model->discount());
    }

    /**
     * ==========================================
     * ZONE DISCOUNT SETUP - FILLABLE
     * ==========================================
     * 07. Test ZoneDiscountSetup fillable attributes
     * ==========================================
     */
    public function test_zone_discount_setup_fillable()
    {
        $model = new ZoneDiscountSetup();
        $this->assertContains('zone_id', $model->getFillable());
        $this->assertContains('discount_setup_id', $model->getFillable());
    }

    /**
     * ==========================================
     * ZONE DISCOUNT SETUP - RELATIONS
     * ==========================================
     * 08. Test ZoneDiscountSetup has zone and discount relations
     * ==========================================
     */
    public function test_zone_discount_setup_relations()
    {
        $model = new ZoneDiscountSetup();
        $this->assertNotNull($model->zone());
        $this->assertNotNull($model->discount());
    }
}
