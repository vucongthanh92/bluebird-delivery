<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\Role;
use Modules\UserManagement\Repositories\EmployeeRoleRepository;
use Tests\Unit\UnitTestCase;

class EmployeeRoleRepositoryTest extends UnitTestCase
{
    public function test_update_and_destroy(): void
    {
        /** @var EmployeeRoleRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(EmployeeRoleRepository::class, [new Role()])->makePartial();
        $item = Mockery::mock(Role::class)->makePartial();
        $item->shouldReceive('save')->once();
        $item->shouldReceive('delete')->once();
        $repo->shouldReceive('getBy')->twice()->andReturn($item);

        $this->assertSame($item, $repo->update(['status' => 1], '1'));
        $this->assertSame($item, $repo->destroy('1'));
    }
}
