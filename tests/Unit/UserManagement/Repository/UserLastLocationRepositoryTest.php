<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\UserLastLocation;
use Modules\UserManagement\Repositories\UserLastLocationRepository;
use Tests\Unit\UnitTestCase;

class UserLastLocationRepositoryTest extends UnitTestCase
{
    public function test_update_or_create(): void
    {
        $location = Mockery::mock(UserLastLocation::class)->makePartial();
        $query = Mockery::mock();

        $location->shouldReceive('query')->once()->andReturn($query);
        $query->shouldReceive('updateOrInsert')->once()->andReturnTrue();

        $repo = new UserLastLocationRepository($location);

        $result = $repo->updateOrCreate([
            'user_id' => 'u1',
            'type' => 'driver',
            'latitude' => 1,
            'longitude' => 2,
            'zone_id' => 'z1',
        ]);

        $this->assertTrue($result);
    }
}
