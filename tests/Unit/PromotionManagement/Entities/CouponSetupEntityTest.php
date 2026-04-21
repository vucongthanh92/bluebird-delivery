<?php

namespace Tests\Unit\PromotionManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Modules\PromotionManagement\Entities\CouponSetup;
use Modules\UserManagement\Entities\User;

class CouponSetupEntityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * COUPON SETUP MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 01. Test CouponSetup has expected fillable attributes
     * ==========================================
     */
    public function test_fillable_attributes()
    {
        $model = new CouponSetup();
        $this->assertContains('name', $model->getFillable());
        $this->assertContains('coupon_code', $model->getFillable());
        $this->assertContains('is_active', $model->getFillable());
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - CASTS
     * ==========================================
     * 02. Test category_coupon_type is cast to array
     * ==========================================
     */
    public function test_casts_category_coupon_type_to_array()
    {
        $model = new CouponSetup();
        $model->setRawAttributes([
            'category_coupon_type' => json_encode([ALL]),
        ]);
        $this->assertIsArray($model->category_coupon_type);
        $this->assertSame([ALL], $model->category_coupon_type);
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - CASTS
     * ==========================================
     * 03. Test limit is cast to integer
     * ==========================================
     */
    public function test_casts_limit_to_integer()
    {
        $model = new CouponSetup();
        $model->limit = '10';
        $this->assertIsInt($model->limit);
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - RELATIONS
     * ==========================================
     * 04. Test CouponSetup has all expected relations
     * ==========================================
     */
    public function test_relations_are_not_null()
    {
        $model = new CouponSetup();
        $this->assertNotNull($model->categories());
        $this->assertNotNull($model->trips());
        $this->assertNotNull($model->appliedCoupons());
        $this->assertNotNull($model->vehicleCategories());
        $this->assertNotNull($model->zones());
        $this->assertNotNull($model->customerLevels());
        $this->assertNotNull($model->customers());
        $this->assertNotNull($model->customer());
        $this->assertNotNull($model->level());
        $this->assertNotNull($model->logs());
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - ACCESSOR: zone_coupon
     * ==========================================
     * 05. Test getZoneCouponAttribute returns [ALL] when zone_coupon_type is ALL
     * ==========================================
     */
    public function test_zone_coupon_accessor_returns_all_when_type_is_all()
    {
        $model = new CouponSetup();
        $model->zone_coupon_type = ALL;
        $result = $model->getZoneCouponAttribute();
        $this->assertEquals([ALL], $result);
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - ACCESSOR: customer_level_coupon
     * ==========================================
     * 06. Test getCustomerLevelCouponAttribute returns [ALL] when type is ALL
     * ==========================================
     */
    public function test_customer_level_coupon_accessor_returns_all_when_type_is_all()
    {
        $model = new CouponSetup();
        $model->customer_level_coupon_type = ALL;
        $result = $model->getCustomerLevelCouponAttribute();
        $this->assertEquals([ALL], $result);
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - ACCESSOR: customer_coupon
     * ==========================================
     * 07. Test getCustomerCouponAttribute returns [ALL] when type is ALL
     * ==========================================
     */
    public function test_customer_coupon_accessor_returns_all_when_type_is_all()
    {
        $model = new CouponSetup();
        $model->customer_coupon_type = ALL;
        $result = $model->getCustomerCouponAttribute();
        $this->assertEquals([ALL], $result);
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - ACCESSOR: category_coupon (ALL)
     * ==========================================
     * 08. Test getCategoryCouponAttribute returns [ALL] when category_coupon_type contains ALL
     * ==========================================
     */
    public function test_category_coupon_accessor_returns_all()
    {
        $model = new CouponSetup();
        $model->category_coupon_type = [ALL];
        $this->assertEquals([ALL], $model->getCategoryCouponAttribute());
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - ACCESSOR: category_coupon (PARCEL only)
     * ==========================================
     * 09. Test getCategoryCouponAttribute returns [PARCEL] when only PARCEL
     * ==========================================
     */
    public function test_category_coupon_accessor_returns_parcel_only()
    {
        $model = new CouponSetup();
        $model->category_coupon_type = [PARCEL];
        $this->assertEquals([PARCEL], $model->getCategoryCouponAttribute());
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - ACCESSOR: category_coupon (empty)
     * ==========================================
     * 10. Test getCategoryCouponAttribute returns empty array when no matching types
     * ==========================================
     */
    public function test_category_coupon_accessor_returns_empty_for_unknown_type()
    {
        $model = new CouponSetup();
        $model->category_coupon_type = ['unknown'];
        $this->assertEquals([], $model->getCategoryCouponAttribute());
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - BOOT HOOK
     * ==========================================
     * 11. Test updating CouponSetup creates ActivityLog
     * ==========================================
     */
    public function test_updated_creates_activity_log()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $coupon = CouponSetup::factory()->create(['is_active' => 1]);
        $coupon->update(['is_active' => 0]);

        $this->assertDatabaseCount('activity_logs', 1);
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - BOOT HOOK
     * ==========================================
     * 12. Test deleting CouponSetup creates ActivityLog
     * ==========================================
     */
    public function test_deleted_creates_activity_log()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $coupon = CouponSetup::factory()->create();
        $coupon->delete();

        $this->assertDatabaseCount('activity_logs', 1);
    }

    /**
     * ==========================================
     * COUPON SETUP MODEL - FACTORY
     * ==========================================
     * 13. Test factory creates a CouponSetup record
     * ==========================================
     */
    public function test_factory_creates_record()
    {
        $coupon = CouponSetup::factory()->create();
        $this->assertDatabaseHas('coupon_setups', ['id' => $coupon->id]);
    }
}
