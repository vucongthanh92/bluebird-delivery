<?php

namespace Tests\Unit\PromotionManagement\Entities;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Modules\PromotionManagement\Entities\BannerSetup;
use Modules\UserManagement\Entities\User;

class BannerSetupEntityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * ==========================================
     * BANNER SETUP MODEL - FILLABLE ATTRIBUTES
     * ==========================================
     * 01. Test BannerSetup has expected fillable attributes
     * ==========================================
     */
    public function test_fillable_attributes()
    {
        $model = new BannerSetup();
        $expected = [
            'name', 'description', 'time_period', 'display_position',
            'redirect_link', 'banner_group', 'start_date', 'end_date',
            'image', 'total_redirection', 'is_active', 'deleted_at',
            'created_at', 'updated_at',
        ];
        $this->assertEquals($expected, $model->getFillable());
    }

    /**
     * ==========================================
     * BANNER SETUP MODEL - CASTS
     * ==========================================
     * 02. Test BannerSetup casts is_active to boolean
     * ==========================================
     */
    public function test_casts_is_active_to_boolean()
    {
        $model = new BannerSetup();
        $model->is_active = 1;
        $this->assertIsBool($model->is_active);
        $this->assertTrue($model->is_active);
    }

    /**
     * ==========================================
     * BANNER SETUP MODEL - CASTS
     * ==========================================
     * 03. Test BannerSetup casts total_redirection to float
     * ==========================================
     */
    public function test_casts_total_redirection_to_float()
    {
        $model = new BannerSetup();
        $model->total_redirection = '5';
        $this->assertIsFloat($model->total_redirection);
    }

    /**
     * ==========================================
     * BANNER SETUP MODEL - RELATIONS
     * ==========================================
     * 04. Test BannerSetup has logs morphMany relation
     * ==========================================
     */
    public function test_logs_relation_is_not_null()
    {
        $model = new BannerSetup();
        $this->assertNotNull($model->logs());
    }

    /**
     * ==========================================
     * BANNER SETUP MODEL - SCOPE
     * ==========================================
     * 05. Test scopeOfStatus filters by is_active
     * ==========================================
     */
    public function test_scope_of_status()
    {
        BannerSetup::factory()->create(['is_active' => true]);
        BannerSetup::factory()->create(['is_active' => false]);

        $this->assertCount(1, BannerSetup::query()->ofStatus(1)->get());
        $this->assertCount(1, BannerSetup::query()->ofStatus(0)->get());
    }

    /**
     * ==========================================
     * BANNER SETUP MODEL - BOOT HOOK
     * ==========================================
     * 06. Test updating BannerSetup creates an ActivityLog
     * ==========================================
     */
    public function test_updated_creates_activity_log()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $banner = BannerSetup::factory()->create(['is_active' => true]);
        $banner->update(['is_active' => false]);

        $this->assertDatabaseCount('activity_logs', 1);
    }

    /**
     * ==========================================
     * BANNER SETUP MODEL - BOOT HOOK
     * ==========================================
     * 07. Test deleting BannerSetup creates an ActivityLog
     * ==========================================
     */
    public function test_deleted_creates_activity_log()
    {
        $user = User::factory()->create();
        Auth::login($user);

        $banner = BannerSetup::factory()->create();
        $banner->delete();

        $this->assertDatabaseCount('activity_logs', 1);
    }

    /**
     * ==========================================
     * BANNER SETUP MODEL - FACTORY
     * ==========================================
     * 08. Test factory creates a BannerSetup record
     * ==========================================
     */
    public function test_factory_creates_record()
    {
        $banner = BannerSetup::factory()->create();
        $this->assertDatabaseHas('banner_setups', ['id' => $banner->id]);
    }
}
