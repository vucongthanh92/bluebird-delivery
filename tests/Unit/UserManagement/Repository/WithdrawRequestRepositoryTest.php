<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\WithdrawRequest;
use Modules\UserManagement\Repositories\WithdrawRequestRepository;
use Tests\Unit\UnitTestCase;

class WithdrawRequestRepositoryTest extends UnitTestCase
{
    public function test_update_and_destroy(): void
    {
        $requestModel = Mockery::mock(WithdrawRequest::class)->makePartial();
        $query = Mockery::mock();
        $item = Mockery::mock(WithdrawRequest::class)->makePartial();

        $item->shouldReceive('save')->once();
        $item->shouldReceive('delete')->once();

        $requestModel->shouldReceive('where')->once()->with('id', '1')->andReturn($query);
        $query->shouldReceive('first')->once()->andReturn($item);
        $requestModel->shouldReceive('where')->once()->with('id', '1')->andReturn($query);
        $query->shouldReceive('first')->once()->andReturn($item);

        $repo = new WithdrawRequestRepository($requestModel);

        $this->assertSame($item, $repo->update(['column' => 'id', 'is_approved' => 1], '1'));
        $this->assertSame($item, $repo->destroy('1'));
    }
}
