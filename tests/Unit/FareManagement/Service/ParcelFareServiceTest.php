<?php

namespace Tests\Unit\FareManagement;

use Tests\TestCase;
use Modules\FareManagement\Service\ParcelFareService;
use Modules\FareManagement\Repository\ParcelFareRepositoryInterface;
use Mockery;

class ParcelFareServiceTest extends TestCase
{
    public function test_create_creates_new_parcel_fare()
    {
        $repo = Mockery::mock(ParcelFareRepositoryInterface::class);
        $repo->shouldReceive('findOneBy')->andReturn(null);
        $repo->shouldReceive('create')->once();

        $service = new ParcelFareService($repo);

        $service->create([
            'zone_id' => 1,
            'base_fare' => 10,
            'parcel_category' => [1],
            'parcel_weight' => collect([['id' => 1]]),
            'weight_1' => [1 => 5],
        ]);

        $this->assertTrue(true);
    }
}
