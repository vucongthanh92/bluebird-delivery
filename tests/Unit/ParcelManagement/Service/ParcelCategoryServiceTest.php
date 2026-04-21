<?php

namespace Tests\Unit\ParcelManagement\Service;

use Tests\TestCase;
use Mockery;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\UploadedFile;
use Modules\ParcelManagement\Entities\ParcelCategory;
use Modules\ParcelManagement\Service\ParcelCategoryService;
use Modules\ParcelManagement\Repository\ParcelCategoryRepositoryInterface;

class ParcelCategoryServiceTest extends TestCase
{
    private $repo;
    private ParcelCategoryService $service;

    // Set up the test environment and create a mock repository
    public function setUp(): void
    {
        parent::setUp();
        $this->repo = Mockery::mock(ParcelCategoryRepositoryInterface::class);
        $this->service = new ParcelCategoryService($this->repo);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY SERVICE - CREATE METHOD
     * ==========================================
     * 01. Test create maps fields and calls repo create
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
            'category_name' => 'Small',
            'short_desc' => 'Small parcel',
            'dimension_text' => '10x10',
            'category_icon' => UploadedFile::fake()->image('icon.png'),
        ]);

        $this->assertSame('Small', $captured['name']);
        $this->assertSame('Small parcel', $captured['description']);
        $this->assertSame('10x10', $captured['dimension_text']);
        $this->assertIsString($captured['image']);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY SERVICE - UPDATE METHOD
     * ==========================================
     * 02. Test update without icon does not include image
     * ==========================================
     */
    public function test_update_without_icon_does_not_include_image(): void
    {
        $this->repo->shouldReceive('findOne')->andReturn(new ParcelCategory(['image' => 'old.png']));

        $captured = null;
        $this->repo->shouldReceive('update')
            ->once()
            ->andReturnUsing(function ($id, $data) use (&$captured) {
                $captured = $data;
                return null;
            });

        $this->service->update('id-1', [
            'category_name' => 'Updated',
            'short_desc' => 'Updated desc',
            'dimension_text' => '20x20',
        ]);

        $this->assertSame('Updated', $captured['name']);
        $this->assertSame('Updated desc', $captured['description']);
        $this->assertSame('20x20', $captured['dimension_text']);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY SERVICE - UPDATE METHOD
     * ==========================================
     * 03. Test update with icon includes image
     * ==========================================
     */
    public function test_update_with_icon_includes_image(): void
    {
        $this->repo->shouldReceive('findOne')->andReturn(new ParcelCategory(['image' => 'old.png']));

        $captured = null;
        $this->repo->shouldReceive('update')
            ->once()
            ->andReturnUsing(function ($id, $data) use (&$captured) {
                $captured = $data;
                return null;
            });

        $this->service->update('id-1', [
            'category_name' => 'Updated',
            'short_desc' => 'Updated desc',
            'dimension_text' => '20x20',
            'category_icon' => UploadedFile::fake()->image('icon.png'),
        ]);

        $this->assertSame('Updated', $captured['name']);
        $this->assertSame('Updated desc', $captured['description']);
        $this->assertSame('20x20', $captured['dimension_text']);
        $this->assertIsString($captured['image']);
    }


    /**
     * ==========================================
     * PARCEL CATEGORY SERVICE - CREATE METHOD
     * ==========================================
     * 04. Test export maps rows correctly
     * ==========================================
     */
    public function test_export_maps_rows(): void
    {
        /** @var ParcelCategoryService&\Mockery\MockInterface $service */

        $service = Mockery::mock(ParcelCategoryService::class, [$this->repo])->makePartial();
        $service->shouldReceive('index')->once()->andReturn(new EloquentCollection([
            [
                'id' => 'cat-1',
                'name' => 'Small',
                'parcels' => collect([1, 2, 3]),
                'is_active' => 1,
            ],
        ]));

        $result = $service->export();

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertSame([
            [
                'Id' => 'cat-1',
                'Parcel Category Name' => 'Small',
                'Total Delivered' => 3,
                'Status' => 'Active',
            ],
        ], $result->values()->toArray());
    }
}
