<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\TimeTrack;
use Modules\UserManagement\Repositories\TimeTrackRepository;
use Tests\Unit\UnitTestCase;

class TimeTrackRepositoryTest extends UnitTestCase
{
    public function test_get_by_returns_latest_model(): void
    {
        $track = Mockery::mock(TimeTrack::class)->makePartial();
        $query = Mockery::mock();
        $result = Mockery::mock(TimeTrack::class)->makePartial();

        $track->shouldReceive('query')->once()->andReturn($query);
        $query->shouldReceive('when')->times(2)->andReturnSelf();
        $query->shouldReceive('latest')->once()->andReturnSelf();
        $query->shouldReceive('first')->once()->andReturn($result);

        $repo = new TimeTrackRepository($track);

        $this->assertSame($result, $repo->getBy('id', '1', [
            'id' => '1',
            'date' => now()->toDateString(),
        ]));
    }
}
