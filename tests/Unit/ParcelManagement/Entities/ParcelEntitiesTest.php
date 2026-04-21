<?php

namespace Tests\Unit\ParcelManagement\Entities;

use Tests\TestCase;
use Illuminate\Support\Facades\Auth;
use Modules\AdminModule\Entities\ActivityLog;
use Modules\ParcelManagement\Entities\ParcelCategory;
use Modules\ParcelManagement\Entities\ParcelInformation;
use Modules\ParcelManagement\Entities\ParcelUserInfomation;
use Modules\ParcelManagement\Entities\ParcelWeight;
use Modules\UserManagement\Entities\User;

class ParcelEntitiesTest extends TestCase
{

    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 01. Test ParcelCategory fillable attributes
     * ==========================================
     */
    public function test_parcel_category_fillable_attributes(): void
    {
        $model = new ParcelCategory();
        $expected = [
            'name',
            'description',
            'dimension_text',
            'image',
            'is_active',
            'deleted_at',
            'created_at',
            'updated_at',
        ];

        $this->assertEquals($expected, $model->getFillable());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 02. Test ParcelCategory casts is_active to boolean
     * ==========================================
     */
    public function test_parcel_category_casts_is_active_to_boolean(): void
    {
        $model = new ParcelCategory();
        $model->is_active = 1;
        $this->assertIsBool($model->is_active);
        $this->assertTrue($model->is_active);
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 03. Test ParcelCategory relations
     * ==========================================
     */
    public function test_parcel_category_relations(): void
    {
        $model = new ParcelCategory();
        $this->assertNotNull($model->parcels());
        $this->assertNotNull($model->weightFares());
        $this->assertNotNull($model->logs());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 04. Test ParcelCategory updated creates activity log
     * ==========================================
     */
    public function test_parcel_category_updated_creates_activity_log(): void
    {
        $user = User::factory()->create();
        Auth::login($user);

        $category = ParcelCategory::query()->create([
            'name' => 'Small',
            'description' => 'Small parcel',
            'dimension_text' => '10x10',
            'image' => 'small.png',
            'is_active' => 1,
        ]);

        $category->update(['name' => 'Small Updated']);

        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertEquals(ParcelCategory::class, ActivityLog::first()->logable_type);
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 05. Test ParcelCategory deleted creates activity log
     * ==========================================
     */
    public function test_parcel_category_deleted_creates_activity_log(): void
    {
        $user = User::factory()->create(['user_type' => CUSTOMER]);
        Auth::login($user);

        $category = ParcelCategory::query()->create([
            'name' => 'Medium',
            'description' => 'Medium parcel',
            'dimension_text' => '20x20',
            'image' => 'medium.png',
            'is_active' => 1,
        ]);

        $category->delete();

        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertEquals(ParcelCategory::class, ActivityLog::first()->logable_type);
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 06. Test ParcelInformation fillable attributes
     * ==========================================
     */
    public function test_parcel_information_fillable_attributes(): void
    {
        $model = new ParcelInformation();
        $expected = [
            'parcel_category_id',
            'trip_request_id',
            'payer',
            'weight',
            'created_at',
            'updated_at',
        ];

        $this->assertEquals($expected, $model->getFillable());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 07. Test ParcelInformation casts weight to double
     * ==========================================
     */
    public function test_parcel_information_casts_weight_to_double(): void
    {
        $model = new ParcelInformation();
        $model->weight = '5.5';
        $this->assertIsFloat($model->weight);
        $this->assertSame(5.5, $model->weight);
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 08. Test ParcelInformation relations
     * ==========================================
     */
    public function test_parcel_information_relations(): void
    {
        $model = new ParcelInformation();
        $this->assertNotNull($model->trip());
        $this->assertNotNull($model->tripStatus());
        $this->assertNotNull($model->parcelCategory());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 09. Test ParcelUserInformation fillable attributes
     * ==========================================
     */
    public function test_parcel_user_information_fillable_attributes(): void
    {
        $model = new ParcelUserInfomation();
        $expected = [
            'trip_request_id',
            'contact_number',
            'name',
            'address',
            'flat',
            'user_type',
            'created_at',
            'updated_at',
        ];

        $this->assertEquals($expected, $model->getFillable());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 10. Test ParcelUserInformation relations
     * ==========================================
     */
    public function test_parcel_user_information_relations(): void
    {
        $model = new ParcelUserInfomation();
        $this->assertNotNull($model->trip());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 11. Test ParcelWeight fillable attributes
     * ==========================================
     */
    public function test_parcel_weight_fillable_attributes(): void
    {
        $model = new ParcelWeight();
        $expected = [
            'min_weight',
            'max_weight',
            'is_active',
            'deleted_at',
            'created_at',
            'updated_at',
        ];

        $this->assertEquals($expected, $model->getFillable());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 12. Test ParcelWeight casts fields
     * ==========================================
     */
    public function test_parcel_weight_casts_fields(): void
    {
        $model = new ParcelWeight();
        $model->min_weight = '1.25';
        $model->max_weight = '5.50';
        $model->is_active = 1;

        $this->assertEquals($model->min_weight, '1.25');
        $this->assertEquals($model->max_weight, '5.50');
        $this->assertEquals($model->is_active, 1);
        $this->assertTrue($model->is_active);
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 13. Test ParcelWeight relations
     * ==========================================
     */
    public function test_parcel_weight_relations(): void
    {
        $model = new ParcelWeight();
        $this->assertNotNull($model->logs());
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 14. Test ParcelWeight updated creates activity log
     * ==========================================
     */
    public function test_parcel_weight_updated_creates_activity_log(): void
    {
        $user = User::factory()->create();
        Auth::login($user);

        $weight = ParcelWeight::query()->create([
            'min_weight' => 0,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $weight->update(['max_weight' => 10]);

        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertEquals(ParcelWeight::class, ActivityLog::first()->logable_type);
    }


    /**
     * ==========================================
     * ParcelEntitiesTest - ParcelManagement Module
     * ==========================================
     * 15. Test ParcelWeight deleted creates activity log
     * ==========================================
     */
    public function test_parcel_weight_deleted_creates_activity_log(): void
    {
        $user = User::factory()->create(['user_type' => CUSTOMER]);
        Auth::login($user);

        $weight = ParcelWeight::query()->create([
            'min_weight' => 0,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $weight->delete();

        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertEquals(ParcelWeight::class, ActivityLog::first()->logable_type);
    }
}
