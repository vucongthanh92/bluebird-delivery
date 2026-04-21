<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Repositories\UserRepository;
use Tests\Unit\UnitTestCase;

class UserRepositoryTest extends UnitTestCase
{
    public function test_get_by_returns_model(): void
    {
        $user = Mockery::mock(User::class)->makePartial();
        $query = Mockery::mock();
        $row = Mockery::mock(User::class)->makePartial();

        $user->shouldReceive('query')->once()->andReturn($query);
        $query->shouldReceive('when')->once()->andReturnSelf();
        $query->shouldReceive('where')->once()->with(['phone' => '0123'])->andReturnSelf();
        $query->shouldReceive('first')->once()->andReturn($row);

        $repo = new UserRepository($user);

        $this->assertSame($row, $repo->getBy([
            'value' => '0123',
            'user_type' => DRIVER,
        ]));
    }
}
