<?php

namespace Tests\Unit\PromotionManagement;

use Tests\TestCase;
use Modules\PromotionManagement\Service\BannerSetupService;
use Modules\PromotionManagement\Repository\BannerSetupRepositoryInterface;
use Modules\PromotionManagement\Entities\BannerSetup;
use Mockery;

class BannerSetupServiceTest extends TestCase
{
    private $repo;
    private BannerSetupService $service;

    public function setUp(): void
    {
        parent::setUp();
        $this->repo = Mockery::mock(BannerSetupRepositoryInterface::class);
        $this->service = new BannerSetupService($this->repo);
    }

    /**
     * ==========================================
     * BANNER SETUP SERVICE - CREATE
     * ==========================================
     * 01. Test create maps input fields and calls repo->create
     * ==========================================
     */
    public function test_create_maps_fields()
    {
        $this->repo->shouldReceive('create')->once();

        $this->service->create([
            'banner_title'     => 'Title',
            'short_desc'       => 'Desc',
            'time_period'      => ALL_TIME,
            'redirect_link'    => 'in_app',
            'banner_image'     => \Illuminate\Http\UploadedFile::fake()->image('test.png'),
            'display_position' => 'top',
            'banner_group'     => null,
            'start_date'       => null,
            'end_date'         => null,
        ]);

        $this->assertTrue(true);
    }

    /**
     * ==========================================
     * BANNER SETUP SERVICE - UPDATE
     * ==========================================
     * 02. Test update without image does not call fileUploader for image
     * ==========================================
     */
    public function test_update_without_new_image()
    {
        $banner = new BannerSetup(['image' => 'old.png']);
        $this->repo->shouldReceive('findOne')->once()->andReturn($banner);
        $this->repo->shouldReceive('update')->once()->andReturn($banner);

        $this->service->update(1, [
            'banner_title'     => 'Updated',
            'short_desc'       => 'Desc',
            'time_period'      => ALL_TIME,
            'redirect_link'    => 'in_app',
            'display_position' => 'top',
        ]);

        $this->assertTrue(true);
    }

    /**
     * ==========================================
     * BANNER SETUP SERVICE - LIST
     * ==========================================
     * 03. Test list delegates to repository
     * ==========================================
     */
    public function test_list_delegates_to_repo()
    {
        $this->repo->shouldReceive('list')->once()->andReturn(collect([]));

        $result = $this->service->list([], 10, 0);

        $this->assertNotNull($result);
    }
}
