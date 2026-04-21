<?php

namespace Tests\Unit\ParcelManagement\Repository;

use Tests\TestCase;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Modules\ParcelManagement\Entities\ParcelWeight;
use Modules\ParcelManagement\Repositories\ParcelWeightRepository;
use Database\Factories\UserFactory;

class ParcelWeightRepositoryTest extends TestCase
{
    protected ParcelWeightRepository $repository;

    // Set up the test environment and create a repository instance
    public function setUp(): void
    {
        parent::setUp();
        $this->repository = new ParcelWeightRepository(new ParcelWeight());

        $adminLogin = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLogin);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - CREATE METHOD
     * ==========================================
     * 01. Test store creates weight
     * ==========================================
     */
    public function test_get_filters_by_search_and_status_returns_paginator(): void
    {
        ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);
        ParcelWeight::query()->create([
            'min_weight' => 6,
            'max_weight' => 10,
            'is_active' => 0,
        ]);

        $result = $this->repository->get(
            limit: 10,
            offset: 1,
            dynamic_page: false,
            attributes: [
                'search' => '3',
                'value' => 'active',
                'query' => 'is_active',
            ]
        );

        $this->assertCount(1, $result->items());
        $this->assertSame(1.0, (float) $result->items()[0]->min_weight);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - GET METHOD
     * ==========================================
     * 02. Test get by returns model
     * ==========================================
     */
    public function test_get_by_returns_model(): void
    {
        $weight = ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $found = $this->repository->getBy(column: 'id', value: $weight->id);

        $this->assertInstanceOf(ParcelWeight::class, $found);
        $this->assertSame($weight->name, $found->name);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - CREATE METHOD
     * ==========================================
     * 03. Test store creates weight
     * ==========================================
     */
    public function test_store_creates_weight(): void
    {
        $created = $this->repository->store([
            'minimum_weight' => 2,
            'maximum_weight' => 8,
        ]);

        $this->assertInstanceOf(ParcelWeight::class, $created);
        $this->assertDatabaseHas('parcel_weights', [
            'id' => $created->id,
        ]);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - CREATE METHOD
     * ==========================================
     * 04. Test store throws on overlapping weight
     * ==========================================
     */
    public function test_update_status_updates_is_active(): void
    {
        $weight = ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $updated = $this->repository->update(['status' => 0], $weight->id);

        $this->assertSame(false, $updated->fresh()->is_active);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - UPDATE METHOD
     * ==========================================
     * 05. Test update updates fields when no overlap
     * ==========================================
     */
    public function test_update_updates_fields_when_no_overlap(): void
    {
        $weight = ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $updated = $this->repository->update([
            'minimum_weight' => 6,
            'maximum_weight' => 10,
        ], $weight->id);

        $updated->refresh();

        $this->assertSame(6.0, (float) $updated->min_weight);
        $this->assertSame(10.0, (float) $updated->max_weight);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - UPDATE METHOD
     * ==========================================
     * 06. Test update throws on overlapping weight
     * ==========================================
     */
    public function test_update_throws_on_overlapping_weight(): void
    {
        ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);
        $weight = ParcelWeight::query()->create([
            'min_weight' => 6,
            'max_weight' => 10,
            'is_active' => 1,
        ]);

        $this->expectException(HttpException::class);

        $this->repository->update([
            'minimum_weight' => 4,
            'maximum_weight' => 8,
        ], $weight->id);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - DESTROY METHOD
     * ==========================================
     * 07. Test destroy soft deletes weight
     * ==========================================
     */
    public function test_destroy_soft_deletes_weight(): void
    {
        $weight = ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $deleted = $this->repository->destroy($weight->id);

        $this->assertSame($weight->name, $deleted->name);
        $this->assertSoftDeleted('parcel_weights', ['id' => $weight->id]);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - DOWNLOAD METHOD
     * ==========================================
     * 08. Test download returns matching records
     * ==========================================
     */
    public function test_download_returns_matching_records(): void
    {
        ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);
        ParcelWeight::query()->create([
            'min_weight' => 6,
            'max_weight' => 10,
            'is_active' => 0,
        ]);

        $result = $this->repository->download([
            'search' => '3',
            'value' => 'active',
            'query' => 'is_active',
        ]);

        $this->assertCount(1, $result);
        $this->assertSame(1.0, (float) $result->first()->min_weight);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - TRASHED METHOD
     * ==========================================
     * 09. Test trashed returns soft deleted records
     * ==========================================
     */
    public function test_trashed_returns_soft_deleted_records(): void
    {
        $weight = ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $weight->delete();

        $result = $this->repository->trashed(['search' => '3']);

        $this->assertCount(1, $result->items());
        $this->assertSame(1.0, (float) $result->items()[0]->min_weight);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - RESTORE METHOD
     * ==========================================
     * 10. Test restore restores soft deleted record
     * ==========================================
     */
    public function test_restore_restores_soft_deleted_record(): void
    {
        $weight = ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $weight->delete();

        $restored = $this->repository->restore($weight->id);

        $this->assertTrue($restored);
        $this->assertDatabaseHas('parcel_weights', [
            'id' => $weight->id,
            'deleted_at' => null,
        ]);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT REPOSITORY - PERMANENT DELETE METHOD
     * ==========================================
     * 11. Test permanent delete removes record
     * ==========================================
     */
    public function test_permanent_delete_removes_record(): void
    {
        $weight = ParcelWeight::query()->create([
            'min_weight' => 1,
            'max_weight' => 5,
            'is_active' => 1,
        ]);

        $weight->delete();

        $deleted = $this->repository->permanentDelete($weight->id);

        $this->assertSame($weight->name, $deleted->name);
        $this->assertDatabaseMissing('parcel_weights', ['id' => $weight->id]);
    }
}
