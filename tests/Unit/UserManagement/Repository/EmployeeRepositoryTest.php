<?php

namespace Tests\Unit\UserManagement\Repository;

use App\Models\User as AppUser;
use Mockery;
use Modules\UserManagement\Repositories\EmployeeRepository;
use Tests\Unit\UnitTestCase;

class EmployeeRepositoryTest extends UnitTestCase
{
    public function test_update_destroy_restore_and_permanent_delete(): void
    {
        $employeeModel = Mockery::mock(AppUser::class)->makePartial();
        /** @var EmployeeRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(EmployeeRepository::class, [$employeeModel])->makePartial();
        $item = Mockery::mock(AppUser::class)->makePartial();
        $item->shouldReceive('save')->once();
        $item->shouldReceive('delete')->once();
        $item->shouldReceive('forceDelete')->once();
        $item->shouldReceive('restore')->once()->andReturnTrue();
        $repo->shouldReceive('getBy')->twice()->andReturn($item);

        $this->assertSame($item, $repo->update(['status' => 1], '1'));
        $this->assertSame($item, $repo->destroy('1'));

        $query = Mockery::mock();
        $employeeModel->shouldReceive('query')->twice()->andReturn($query);
        $query->shouldReceive('userType')->twice()->with('admin-employee')->andReturnSelf();
        $query->shouldReceive('onlyTrashed')->twice()->andReturnSelf();
        $query->shouldReceive('find')->twice()->with('1')->andReturn($item);

        $this->assertTrue($repo->restore('1'));
        $this->assertSame($item, $repo->permanentDelete('1'));
    }
}
