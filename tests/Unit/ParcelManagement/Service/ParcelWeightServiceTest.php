<?php

namespace Tests\Unit\ParcelManagement\Service;

use Tests\TestCase;
use Mockery;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\ParcelManagement\Entities\ParcelWeight;
use Modules\ParcelManagement\Service\ParcelWeightService;
use Modules\ParcelManagement\Repository\ParcelWeightRepositoryInterface;

class ParcelWeightServiceTest extends TestCase
{
    private $repo;
    private ParcelWeightService $service;

    // Set up the test environment and create a mock repository
    public function setUp(): void
    {
        parent::setUp();
        $this->repo = Mockery::mock(ParcelWeightRepositoryInterface::class);
        $this->service = new ParcelWeightService($this->repo);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT SERVICE - CREATE METHOD
     * ==========================================
     * 01. Test create maps fields and calls repo create
     * ==========================================
     */
    public function test_index_with_status_and_search_calls_repo_get_by(): void
    {
        $this->repo->shouldReceive('getBy')
            ->once()
            ->withArgs(function ($criteria, $searchCriteria) {
                return $criteria === ['is_active' => 1]
                    && $searchCriteria === ['fields' => ['min_weight', 'max_weight'], 'value' => '1-5'];
            })
            ->andReturn(new EloquentCollection([]));

        $result = $this->service->index([
            'status' => 'active',
            'search' => '1-5',
        ]);

        $this->assertNotNull($result);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT SERVICE - CREATE METHOD
     * ==========================================
     * 02. Test create maps fields and calls repo create
     * ==========================================
     */
    public function test_create_maps_fields_and_calls_repo_create(): void
    {
        $captured = null;
        $this->repo->shouldReceive('create')
            ->once()
            ->andReturnUsing(function ($data) use (&$captured) {
                $captured = $data;
                return null;
            });

        $this->service->create([
            'min_weight' => 1,
            'max_weight' => 5,
        ]);

        $this->assertSame(['min_weight' => 1, 'max_weight' => 5], $captured);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT SERVICE - UPDATE METHOD
     * ==========================================
     * 03. Test update maps fields and calls repo update
     * ==========================================
     */
    public function test_update_maps_fields_and_calls_repo_update(): void
    {
        $this->repo->shouldReceive('findOne')->andReturn(new ParcelWeight(['id' => 'id-1']));

        $captured = null;
        $this->repo->shouldReceive('update')
            ->once()
            ->andReturnUsing(function ($id, $data) use (&$captured) {
                $captured = [$id, $data];
                return null;
            });

        $this->service->update('id-1', [
            'min_weight' => 2,
            'max_weight' => 6,
        ]);

        $this->assertSame('id-1', $captured[0]);
        $this->assertSame(['min_weight' => 2, 'max_weight' => 6], $captured[1]);
    }


    /**
     * ==========================================
     * PARCEL WEIGHT SERVICE - EXPORT METHOD
     * ==========================================
     * 04. Test export maps rows correctly
     * ==========================================
     */
    public function test_export_maps_rows(): void
    {
        /** @var ParcelWeightService&\Mockery\MockInterface $service */
        $service = Mockery::mock(ParcelWeightService::class, [$this->repo])->makePartial();

        // Mock the index method to return a collection of ParcelWeight entities
        $service->shouldReceive('index')->once()->andReturn(new EloquentCollection([
            [
                'id' => 'w-1',
                'min_weight' => 1,
                'max_weight' => 5,
                'is_active' => 1,
            ],
        ]));

        $result = $service->export();

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertSame([
            [
                'Id' => 'w-1',
                'Min Weight' => '1 Kg',
                'Max Weight' => '5 Kg',
                'Weight Range' => '1-5Kg',
                'Status' => 'Active',
            ],
        ], $result->values()->toArray());
    }


    /**
     * ==========================================
     * PARCEL WEIGHT SERVICE - EXPORT METHOD
     * ==========================================
     * 05. Test trashed data calls repo with only trashed
     * ==========================================
     */
    public function test_trashed_data_calls_repo_with_only_trashed(): void
    {
        $this->repo->shouldReceive('getBy')
            ->once()
            ->withArgs(function ($criteria, $searchCriteria, $whereInCriteria, $whereBetweenCriteria, $whereHasRelations, $withAvgRelations, $relations, $orderBy, $limit, $offset, $onlyTrashed) {
                return $searchCriteria === ['fields' => ['min_weight', 'max_weight'], 'value' => '2-4']
                    && $onlyTrashed === true;
            })
            ->andReturn(new EloquentCollection([]));

        $result = $this->service->trashedData([
            'search' => '2-4',
        ]);

        $this->assertNotNull($result);
    }
}
