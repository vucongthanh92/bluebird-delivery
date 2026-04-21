<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Repositories\DriverRepository;
use Tests\Unit\UnitTestCase;

class DriverRepositoryTest extends UnitTestCase
{
    public function test_update_destroy_restore_and_permanent_delete(): void
    {
        $driverModel = Mockery::mock(User::class)->makePartial();
        /** @var DriverRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(DriverRepository::class, [$driverModel])->makePartial();
        $item = Mockery::mock(User::class)->makePartial();
        $item->shouldReceive('save')->once();
        $item->shouldReceive('delete')->once();
        $item->shouldReceive('forceDelete')->once();
        $item->shouldReceive('restore')->once()->andReturnTrue();
        $repo->shouldReceive('getBy')->twice()->andReturn($item);

        $this->assertSame($item, $repo->update(['status' => 1], '1'));
        $this->assertSame($item, $repo->destroy('1'));

        $query = Mockery::mock();
        $driverModel->shouldReceive('query')->twice()->andReturn($query);
        $query->shouldReceive('userType')->twice()->with(DRIVER)->andReturnSelf();
        $query->shouldReceive('onlyTrashed')->twice()->andReturnSelf();
        $query->shouldReceive('find')->twice()->with('1')->andReturn($item);

        $this->assertTrue($repo->restore('1'));
        $this->assertSame($item, $repo->permanentDelete('1'));
    }
}
