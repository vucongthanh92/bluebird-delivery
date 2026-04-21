<?php

namespace Tests\Unit\ParcelManagement\Repository;

use Tests\TestCase;
use Illuminate\Support\Facades\Storage;
use Modules\ParcelManagement\Entities\ParcelCategory;
use Modules\ParcelManagement\Entities\ParcelInformation;
use Modules\ParcelManagement\Repositories\ParcelCategoryRepository;
use Modules\TripManagement\Entities\TripRequest;
use Modules\TripManagement\Entities\TripStatus;
use Modules\UserManagement\Entities\User;
use Database\Factories\UserFactory;

class ParcelCategoryRepositoryTest extends TestCase
{
    protected ParcelCategoryRepository $repository;

    // Set up the test environment and create a repository instance
    public function setUp(): void
    {
        parent::setUp();
        $this->repository = new ParcelCategoryRepository(new ParcelCategory());

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - CREATE METHOD
     * ==========================================
     * 01. Test store creates category and uploads image
     * ==========================================
     */
    private function makeTempImage(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'parcel_cat_');
        file_put_contents($path, 'image');
        return $path;
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - GET METHOD
     * ==========================================
     * 02. Test get filters by search and status returns paginator
     * ==========================================
     */
    public function test_get_filters_by_search_and_status_returns_paginator(): void
    {
        ParcelCategory::query()->create([
            'name' => 'Small Parcel',
            'description' => 'Small',
            'image' => 'small.png',
            'is_active' => 1,
        ]);
        ParcelCategory::query()->create([
            'name' => 'Large Parcel',
            'description' => 'Large',
            'image' => 'large.png',
            'is_active' => 0,
        ]);

        $result = $this->repository->get(
            limit: 10,
            offset: 1,
            dynamic_page: false,
            attributes: [
                'search' => 'Small',
                'value' => 'active',
                'query' => 'is_active',
            ]
        );

        $this->assertCount(1, $result->items());
        $this->assertSame('Small Parcel', $result->items()[0]->name);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - GET METHOD
     * ==========================================
     * 03. Test get by returns model
     * ==========================================
     */
    public function test_get_by_returns_model(): void
    {
        $category = ParcelCategory::query()->create([
            'name' => 'Medium Parcel',
            'description' => 'Medium',
            'image' => 'medium.png',
            'is_active' => 1,
        ]);

        $found = $this->repository->getBy(column: 'id', value: $category->id);

        $this->assertInstanceOf(ParcelCategory::class, $found);
        $this->assertSame($category->name, $found->name);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - CREATE METHOD
     * ==========================================
     * 04. Test store creates category and uploads image
     * ==========================================
     */
    public function test_store_creates_category_and_uploads_image(): void
    {
        Storage::fake('public');
        $image = $this->makeTempImage();

        $created = $this->repository->store([
            'category_name' => 'New Category',
            'short_desc' => 'Desc',
            'category_icon' => $image,
        ]);

        $this->assertInstanceOf(ParcelCategory::class, $created);
        $this->assertDatabaseHas('parcel_categories', [
            'id' => $created->id,
            'name' => 'New Category',
        ]);
        $this->assertTrue(Storage::disk('public')->exists('parcel/category/' . $created->image));
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - UPDATE METHOD
     * ==========================================
     * 05. Test update status updates is_active
     * ==========================================
     */
    public function test_update_status_updates_is_active(): void
    {
        $category = ParcelCategory::query()->create([
            'name' => 'Status Category',
            'description' => 'Desc',
            'image' => 'status.png',
            'is_active' => 1,
        ]);

        $updated = $this->repository->update(['status' => 0], $category->id);

        $this->assertSame(false, $updated->fresh()->is_active);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - UPDATE METHOD
     * ==========================================
     * 06. Test update updates fields and image
     * ==========================================
     */
    public function test_update_updates_fields_and_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('parcel/category/old.png', 'old');

        $category = ParcelCategory::query()->create([
            'name' => 'Old Name',
            'description' => 'Old Desc',
            'image' => 'old.png',
            'is_active' => 1,
        ]);

        $newImage = $this->makeTempImage();

        $updated = $this->repository->update([
            'category_name' => 'New Name',
            'short_desc' => 'New Desc',
            'category_icon' => $newImage,
        ], $category->id);

        $updated->refresh();
        $this->assertSame('New Name', $updated->name);
        $this->assertSame('New Desc', $updated->description);
        $this->assertNotSame('old.png', $updated->image);
        $this->assertTrue(Storage::disk('public')->exists('parcel/category/' . $updated->image));
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - UPDATE METHOD
     * ==========================================
     * 07. Test destroy soft deletes category
     * ==========================================
     */
    public function test_destroy_soft_deletes_category(): void
    {
        $category = ParcelCategory::query()->create([
            'name' => 'Delete Category',
            'description' => 'Desc',
            'image' => 'delete.png',
            'is_active' => 1,
        ]);

        $deleted = $this->repository->destroy($category->id);

        $this->assertSame($category->name, $deleted->name);
        $this->assertSoftDeleted('parcel_categories', ['id' => $category->id]);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - GET METHOD
     * ==========================================
     * 08. Test get categorized parcels returns only with status column
     * ==========================================
     */
    public function test_get_categorized_parcels_returns_only_with_status_column(): void
    {
        $user = User::factory()->create();

        $category = ParcelCategory::query()->create([
            'name' => 'Categorized',
            'description' => 'Desc',
            'image' => 'cat.png',
            'is_active' => 1,
        ]);

        $trip = TripRequest::query()->create([
            'ref_id' => 'TRIP-1',
            'customer_id' => $user->id,
            'estimated_fare' => 10,
            'estimated_distance' => 2.5,
            'payment_status' => 'unpaid',
            'current_status' => 'pending',
            'type' => 'parcel',
        ]);

        ParcelInformation::query()->create([
            'parcel_category_id' => $category->id,
            'trip_request_id' => $trip->id,
            'payer' => 'sender',
            'weight' => 2.5,
        ]);

        TripStatus::query()->create([
            'trip_request_id' => $trip->id,
            'customer_id' => $user->id,
            'completed' => now(),
        ]);

        $result = $this->repository->getCategorizedParcels(
            limit: 10,
            offset: 1,
            status_column: 'completed',
            dynamic_page: false,
            attributes: ['search' => 'Categorized']
        );

        $this->assertCount(1, $result->items());
        $this->assertSame('Categorized', $result->items()[0]->name);
        $this->assertCount(1, $result->items()[0]->parcels);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - GET METHOD
     * ==========================================
     * 09. Test download returns models with total delivered
     * ==========================================
     */
    public function test_download_returns_models_with_total_delivered(): void
    {
        $user = User::factory()->create();

        $category = ParcelCategory::query()->create([
            'name' => 'Download Category',
            'description' => 'Desc',
            'image' => 'download.png',
            'is_active' => 1,
        ]);

        $trip = TripRequest::query()->create([
            'ref_id' => 'TRIP-2',
            'customer_id' => $user->id,
            'estimated_fare' => 10,
            'estimated_distance' => 2.5,
            'payment_status' => 'unpaid',
            'current_status' => 'pending',
            'type' => 'parcel',
        ]);

        ParcelInformation::query()->create([
            'parcel_category_id' => $category->id,
            'trip_request_id' => $trip->id,
            'payer' => 'sender',
            'weight' => 1.5,
        ]);

        TripStatus::query()->create([
            'trip_request_id' => $trip->id,
            'customer_id' => $user->id,
            'completed' => now(),
        ]);

        $result = $this->repository->download(['search' => 'Download']);

        $this->assertCount(1, $result);
        $this->assertSame('Download Category', $result->first()->name);
        $this->assertSame(1, $result->first()->total_delivered);
    }


    /**
     * PARCEL CATEGORY REPOSITORY - GET METHOD
     * ==========================================
     * 10. Test trashed returns soft deleted records
     * ==========================================
     */
    public function test_trashed_returns_soft_deleted_records(): void
    {
        $category = ParcelCategory::query()->create([
            'name' => 'Trashed Category',
            'description' => 'Desc',
            'image' => 'trashed.png',
            'is_active' => 1,
        ]);

        $category->delete();

        $result = $this->repository->trashed(['search' => 'Trashed']);

        $this->assertCount(1, $result->items());
        $this->assertSame('Trashed Category', $result->items()[0]->name);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - RESTORE METHOD
     * ==========================================
     * 11. Test restore restores soft deleted record
     * ==========================================
     */
    public function test_restore_restores_soft_deleted_record(): void
    {
        $category = ParcelCategory::query()->create([
            'name' => 'Restore Category',
            'description' => 'Desc',
            'image' => 'restore.png',
            'is_active' => 1,
        ]);

        $category->delete();

        $restored = $this->repository->restore($category->id);

        $this->assertTrue($restored);
        $this->assertDatabaseHas('parcel_categories', [
            'id' => $category->id,
            'deleted_at' => null,
        ]);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY REPOSITORY - PERMANENT DELETE METHOD
     * ==========================================
     * 12. Test permanent delete removes record
     * ==========================================
     */
    public function test_permanent_delete_removes_record(): void
    {
        $category = ParcelCategory::query()->create([
            'name' => 'Permanent Category',
            'description' => 'Desc',
            'image' => 'permanent.png',
            'is_active' => 1,
        ]);

        $category->delete();

        $deleted = $this->repository->permanentDelete($category->id);

        $this->assertSame($category->name, $deleted->name);
        $this->assertDatabaseMissing('parcel_categories', ['id' => $category->id]);
    }
}
