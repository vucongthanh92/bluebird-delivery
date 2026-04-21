<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\DriverDetail;
use Modules\UserManagement\Repositories\DriverDetailsRepository;
use Tests\Unit\UnitTestCase;
use TypeError;

class DriverDetailsRepositoryTest extends UnitTestCase
{
    public function test_update_and_destroy_type_error_for_unimplemented_destroy(): void
    {
        $detailModel = Mockery::mock(DriverDetail::class)->makePartial();
        $query = Mockery::mock();
        $item = Mockery::mock(DriverDetail::class)->makePartial();
        $item->shouldReceive('save')->once();
        $detailModel->shouldReceive('where')->once()->with('user_id', '1')->andReturn($query);
        $query->shouldReceive('first')->once()->andReturn($item);

        $repo = new DriverDetailsRepository($detailModel);
        $this->assertSame($item, $repo->update(['is_online' => 1], '1'));

        $this->expectException(TypeError::class);
        $repo->destroy('1');
    }
}

