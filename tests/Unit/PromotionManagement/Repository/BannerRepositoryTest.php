<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Illuminate\Support\Facades\Storage;
use Modules\PromotionManagement\Entities\BannerSetup;
use Modules\PromotionManagement\Repositories\BannerRepository;
use Database\Factories\UserFactory;

class BannerRepositoryTest extends TestCase
{
    protected BannerRepository $repository;
    protected $adminLogin;

    // Set up the repository and login as admin before each test
    public function setUp(): void
    {
        parent::setUp();
        $this->repository = new BannerRepository(new BannerSetup());

        // Login as admin for permission
        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }


    // Helper method to create a temporary image file for testing
    private function makeTempImage(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'banner_');
        file_put_contents($path, 'image');
        return $path;
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 01. Test get filters by search and returns paginator
     * ==========================================
     */
    public function test_banner_get_filters_by_search_and_returns_paginator(): void
    {
        BannerSetup::query()->create([
            'name' => 'Winter Sale',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'winter.png',
        ]);

        BannerSetup::query()->create([
            'name' => 'Summer Sale',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'summer.png',
        ]);

        $result = $this->repository->get(
            limit: 10,
            offset: 1,
            dynamic_page: false,
            attributes: ['search' => 'Winter']
        );

        $this->assertCount(1, $result->items());
        $this->assertSame('Winter Sale', $result->items()[0]->name);
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 02. Test get by returns model
     * ==========================================
     */
    public function test_banner_get_by_returns_model(): void
    {
        $banner = BannerSetup::query()->create([
            'name' => 'Banner A',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'banner.png',
        ]);

        $found = $this->repository->getBy(column: 'id', value: $banner->id);

        $this->assertInstanceOf(BannerSetup::class, $found);
        $this->assertSame($banner->name, $found->name);
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 03. Test store creates banner and uploads image
     * ==========================================
     */
    public function test_banner_store_creates_banner_and_uploads_image(): void
    {
        Storage::fake('public');
        $image = $this->makeTempImage();

        $created = $this->repository->store([
            'banner_title' => 'New Banner',
            'short_desc' => 'Short desc',
            'time_period' => ALL_TIME,
            'display_position' => 'top',
            'redirect_link' => 'in_app',
            'banner_group' => 'group_a',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'banner_image' => $image,
        ]);

        $this->assertInstanceOf(BannerSetup::class, $created);
        $this->assertDatabaseHas('banner_setups', [
            'id' => $created->id,
            'name' => 'New Banner',
        ]);

        $this->assertTrue(Storage::disk('public')->exists('promotion/banner/' . $created->image));
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 04. Test banner update status updates is_active
     * ==========================================
     */
    public function test_banner_update_status_updates_is_active(): void
    {
        $banner = BannerSetup::query()->create([
            'name' => 'Banner A',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'banner.png',
        ]);

        $updated = $this->repository->update(['status' => 0], $banner->id);

        $this->assertSame(false, $updated->fresh()->is_active);
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 05. Test update updates fields and image
     * ==========================================
     */
    public function test_update_updates_fields_and_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('promotion/banner/old.png', 'old');

        $banner = BannerSetup::query()->create([
            'name' => 'Old Name',
            'description' => 'Old desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'old.png',
        ]);

        $newImage = $this->makeTempImage();

        $updated = $this->repository->update([
            'banner_title' => 'New Name',
            'short_desc' => 'New desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'web',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'banner_image' => $newImage,
        ], $banner->id);

        $updated->refresh();

        $this->assertSame('New Name', $updated->name);
        $this->assertSame('New desc', $updated->description);
        $this->assertNotSame('old.png', $updated->image);
        $this->assertTrue(Storage::disk('public')->exists('promotion/banner/' . $updated->image));
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 06. Test banner destroy soft deletes banner
     * ==========================================
     */
    public function test_banner_destroy_soft_deletes_banner(): void
    {
        $banner = BannerSetup::query()->create([
            'name' => 'Delete Me',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'delete.png',
        ]);

        $deleted = $this->repository->destroy($banner->id);

        $this->assertSame($banner->name, $deleted->name);
        $this->assertSoftDeleted('banner_setups', ['id' => $banner->id]);
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 07. Test banner trashed returns soft deleted records
     * ==========================================
     */
    public function test_banner_trashed_returns_soft_deleted_records(): void
    {
        $banner = BannerSetup::query()->create([
            'name' => 'Trashed Banner',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'trashed.png',
        ]);

        $banner->delete();

        $result = $this->repository->trashed(['search' => 'Trashed']);

        $this->assertCount(1, $result->items());
        $this->assertSame('Trashed Banner', $result->items()[0]->name);
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 08. Test restore restores soft deleted banner
     * ==========================================
     */
    public function test_restore_restores_soft_deleted_banner(): void
    {
        $banner = BannerSetup::query()->create([
            'name' => 'Restore Banner',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'restore.png',
        ]);

        $banner->delete();

        $restored = $this->repository->restore($banner->id);

        $this->assertTrue($restored);
        $this->assertDatabaseHas('banner_setups', [
            'id' => $banner->id,
            'deleted_at' => null,
        ]);
    }


    /**
     * ==========================================
     * BannerRepositoryTest - BannerRepository
     * ==========================================
     * 09. Test permanent delete removes record
     * ==========================================
     */
    public function test_permanent_delete_removes_record(): void
    {
        $banner = BannerSetup::query()->create([
            'name' => 'Permanent Banner',
            'description' => 'Desc',
            'time_period' => ALL_TIME,
            'redirect_link' => 'in_app',
            'image' => 'permanent.png',
        ]);

        $banner->delete();

        $deleted = $this->repository->permanentDelete($banner->id);

        $this->assertSame($banner->name, $deleted->name);
        $this->assertDatabaseMissing('banner_setups', ['id' => $banner->id]);
    }
}
