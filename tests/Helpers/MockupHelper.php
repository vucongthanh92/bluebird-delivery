<?php

namespace Tests\Helpers;

use Mockery;
use Illuminate\Database\Eloquent\Builder;
use Modules\ZoneManagement\Repository\ZoneRepositoryInterface;
use Modules\ZoneManagement\Entities\Zone;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Pusher\Pusher;

trait MockupHelper
{
    protected function mockZoneRepository(Zone $zone): void
    {
        $builderMock = \Mockery::mock(Builder::class);
        $builderMock->shouldReceive('where')
            ->once()
            ->andReturnSelf();

        $builderMock->shouldReceive('first')
            ->once()
            ->andReturn($zone);

        $repoMock = \Mockery::mock(ZoneRepositoryInterface::class);
        $repoMock->shouldReceive('getByPoints')
        ->once()
        ->with(\Mockery::type(\MatanYadaev\EloquentSpatial\Objects\Point::class))
        ->andReturn($builderMock);

        $this->app->instance(ZoneRepositoryInterface::class, $repoMock);
    }

    protected function mockExternalServices()
    {
        // Mock file upload
        Storage::fake('public');

        // Mock external APIs
        Http::fake([
            'api.external.com/*' => Http::response(['status' => 'success']),
            'fcm.googleapis.com/*' => Http::response(['success' => true])
        ]);

        // Mock Pusher
        $this->mock(Pusher::class, function ($mock) {
            $mock->shouldReceive('trigger')->andReturn(true);
        });
    }
}
