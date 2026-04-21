<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Repositories\CustomerRepository;
use Tests\Unit\UnitTestCase;

class CustomerRepositoryTest extends UnitTestCase
{
    public function test_update_destroy_restore_permanent_delete_and_overview_count(): void
    {
        $customerModel = Mockery::mock(User::class)->makePartial();
        /** @var CustomerRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(CustomerRepository::class, [$customerModel])->makePartial();
        $item = Mockery::mock(User::class)->makePartial();
        $item->shouldReceive('update')->once()->with(['is_active' => 1])->andReturnTrue();
        $item->shouldReceive('delete')->once();
        $item->shouldReceive('forceDelete')->once();
        $item->shouldReceive('restore')->once()->andReturnTrue();
        $repo->shouldReceive('getBy')->twice()->andReturn($item);

        $this->assertSame($item, $repo->update(['status' => 1], '1'));
        $this->assertSame($item, $repo->destroy('1'));

        $query = Mockery::mock();
        $customerModel->shouldReceive('query')->twice()->andReturn($query);
        $query->shouldReceive('userType')->twice()->with(CUSTOMER)->andReturnSelf();
        $query->shouldReceive('onlyTrashed')->twice()->andReturnSelf();
        $query->shouldReceive('find')->twice()->with('1')->andReturn($item);
        $this->assertTrue($repo->restore('1'));
        $this->assertSame($item, $repo->permanentDelete('1'));

        $countQuery = Mockery::mock();
        $customerModel->shouldReceive('where')->times(5)->andReturn($countQuery);
        $countQuery->shouldReceive('count')->times(3)->andReturn(1, 2, 3);
        $countQuery->shouldReceive('whereNotNull')->once()->andReturnSelf();
        $countQuery->shouldReceive('whereBetween')->once()->andReturnSelf();
        $countQuery->shouldReceive('count')->times(2)->andReturn(4, 5);

        $overview = $repo->overviewCount();
        $this->assertSame(1, $overview['registered']);
        $this->assertSame(5, $overview['new']);
    }
}
