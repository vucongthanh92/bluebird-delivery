<?php

namespace Tests\Unit\PromotionManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Modules\PromotionManagement\Entities\DiscountSetup;
use Modules\UserManagement\Entities\User;

class DiscountSetupEntityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 01. Test DiscountSetup has expected fillable attributes
     * ==========================================
     */
    public function test_fillable_attributes()
    {
        $model = new DiscountSetup();
        $this->assertContains('title', $model->getFillable());
        $this->assertContains('discount_amount', $model->getFillable());
        $this->assertContains('is_active', $model->getFillable());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - CASTS
     * ==========================================
     * 02. Test module_discount_type is cast to array
     * ==========================================
     */
    public function test_casts_module_discount_type_to_array()
    {
        $model = new DiscountSetup();
        $model->setRawAttributes([
            'module_discount_type' => json_encode([ALL]),
        ]);
        $this->assertIsArray($model->module_discount_type);
        $this->assertSame([ALL], $model->module_discount_type);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - CASTS
     * ==========================================
     * 03. Test is_active is cast to boolean
     * ==========================================
     */
    public function test_casts_is_active_to_boolean()
    {
        $model = new DiscountSetup();
        $model->is_active = 1;
        $this->assertIsBool($model->is_active);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - CASTS
     * ==========================================
     * 04. Test limit_per_user is cast to integer
     * ==========================================
     */
    public function test_casts_limit_per_user_to_integer()
    {
        $model = new DiscountSetup();
        $model->limit_per_user = '5';
        $this->assertIsInt($model->limit_per_user);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - RELATIONS
     * ==========================================
     * 05. Test DiscountSetup has all expected relations
     * ==========================================
     */
    public function test_relations_are_not_null()
    {
        $model = new DiscountSetup();
        $this->assertNotNull($model->vehicleCategories());
        $this->assertNotNull($model->zones());
        $this->assertNotNull($model->customerLevels());
        $this->assertNotNull($model->customers());
        $this->assertNotNull($model->logs());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - ACCESSOR: zone_discount
     * ==========================================
     * 06. Test getZoneDiscountAttribute returns [ALL] when zone_discount_type is ALL
     * ==========================================
     */
    public function test_zone_discount_accessor_returns_all()
    {
        $model = new DiscountSetup();
        $model->zone_discount_type = ALL;
        $this->assertEquals([ALL], $model->getZoneDiscountAttribute());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - ACCESSOR: customer_level_discount
     * ==========================================
     * 07. Test getCustomerLevelDiscountAttribute returns [ALL] when type is ALL
     * ==========================================
     */
    public function test_customer_level_discount_accessor_returns_all()
    {
        $model = new DiscountSetup();
        $model->customer_level_discount_type = ALL;
        $this->assertEquals([ALL], $model->getCustomerLevelDiscountAttribute());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - ACCESSOR: customer_discount
     * ==========================================
     * 08. Test getCustomerDiscountAttribute returns [ALL] when type is ALL
     * ==========================================
     */
    public function test_customer_discount_accessor_returns_all()
    {
        $model = new DiscountSetup();
        $model->customer_discount_type = ALL;
        $this->assertEquals([ALL], $model->getCustomerDiscountAttribute());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - ACCESSOR: module_discount (ALL)
     * ==========================================
     * 09. Test getModuleDiscountAttribute returns [ALL]
     * ==========================================
     */
    public function test_module_discount_accessor_returns_all()
    {
        $model = new DiscountSetup();
        $model->module_discount_type = [ALL];
        $this->assertEquals([ALL], $model->getModuleDiscountAttribute());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - ACCESSOR: module_discount (PARCEL only)
     * ==========================================
     * 10. Test getModuleDiscountAttribute returns [PARCEL] when only PARCEL
     * ==========================================
     */
    public function test_module_discount_accessor_returns_parcel_only()
    {
        $model = new DiscountSetup();
        $model->module_discount_type = [PARCEL];
        $this->assertEquals([PARCEL], $model->getModuleDiscountAttribute());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - ACCESSOR: module_discount (empty)
     * ==========================================
     * 11. Test getModuleDiscountAttribute returns empty array for unknown type
     * ==========================================
     */
    public function test_module_discount_accessor_returns_empty_for_unknown()
    {
        $model = new DiscountSetup();
        $model->module_discount_type = ['unknown'];
        $this->assertEquals([], $model->getModuleDiscountAttribute());
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - BOOT HOOK
     * ==========================================
     * 12. Test updating DiscountSetup creates ActivityLog
     * ==========================================
     */
    public function test_updated_creates_activity_log()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $discount = DiscountSetup::factory()->create(['is_active' => true]);
        $discount->update(['is_active' => false]);

        $this->assertDatabaseCount('activity_logs', 1);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - BOOT HOOK
     * ==========================================
     * 13. Test deleting DiscountSetup creates ActivityLog
     * ==========================================
     */
    public function test_deleted_creates_activity_log()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $discount = DiscountSetup::factory()->create();
        $discount->delete();

        $this->assertDatabaseCount('activity_logs', 1);
    }

    /**
     * ==========================================
     * DISCOUNT SETUP MODEL - FACTORY
     * ==========================================
     * 14. Test factory creates a DiscountSetup record
     * ==========================================
     */
    public function test_factory_creates_record()
    {
        $discount = DiscountSetup::factory()->create();
        $this->assertDatabaseHas('discount_setups', ['id' => $discount->id]);
    }
}
