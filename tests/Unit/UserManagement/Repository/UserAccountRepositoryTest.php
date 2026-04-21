<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\TransactionManagement\Entities\Transaction;
use Modules\UserManagement\Entities\UserAccount;
use Modules\UserManagement\Repositories\UserAccountRepository;
use Tests\Unit\UnitTestCase;

class UserAccountRepositoryTest extends UnitTestCase
{
    public function test_update_and_destroy(): void
    {
        /** @var UserAccountRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(UserAccountRepository::class, [new Transaction(), new UserAccount()])->makePartial();
        $item = Mockery::mock(UserAccount::class)->makePartial();
        $item->shouldReceive('delete')->once();
        $repo->shouldReceive('getBy')->twice()->andReturn($item);

        $this->assertSame($item, $repo->update([], '1'));
        $this->assertSame($item, $repo->destroy('1'));
    }
}
