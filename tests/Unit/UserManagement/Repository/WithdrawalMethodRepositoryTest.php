<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\WithdrawMethod;
use Modules\UserManagement\Repositories\WithdrawalMethodRepository;
use Tests\Unit\UnitTestCase;

class WithdrawalMethodRepositoryTest extends UnitTestCase
{
    public function test_update_destroy_and_ajax_statuses(): void
    {
        $methodModel = Mockery::mock(WithdrawMethod::class)->makePartial();
        $query = Mockery::mock();
        $item = Mockery::mock(WithdrawMethod::class)->makePartial();
        $item->is_default = 1;
        $item->shouldReceive('save')->once();

        $methodModel->shouldReceive('where')->once()->with('is_default', '1')->andReturn($query);
        $query->shouldReceive('first')->once()->andReturn($item);

        $methodForDelete = Mockery::mock(WithdrawMethod::class)->makePartial();
        $methodForDelete->shouldReceive('delete')->once();
        $methodModel->shouldReceive('where')->once()->with('id', '1')->andReturn($query);
        $query->shouldReceive('first')->once()->andReturn($methodForDelete);

        $repo = new WithdrawalMethodRepository($methodModel);

        $updated = $repo->update(['column' => 'is_default', 'is_default' => 1], '1');
        $deleted = $repo->destroy('1');

        $this->assertTrue((bool) $updated->is_default);
        $this->assertSame($methodForDelete, $deleted);

        $methodModel2 = Mockery::mock(WithdrawMethod::class)->makePartial();
        $query2 = Mockery::mock();
        $active = Mockery::mock(WithdrawMethod::class)->makePartial();
        $active->is_default = 0;
        $active->shouldReceive('offsetGet')->with('is_active')->andReturn(0);
        $active->shouldReceive('save')->once();

        $methodModel2->shouldReceive('where')->times(4)->andReturn($query2);
        $query2->shouldReceive('first')->twice()->andReturn($active);
        $query2->shouldReceive('update')->twice()->andReturn(1);

        $repo2 = new WithdrawalMethodRepository($methodModel2);

        $this->assertSame(1, $repo2->AjaxDefaultStatusUpdate('1'));
        $this->assertSame(1, $repo2->AjaxActiveStatusUpdate('1'));
    }
}
