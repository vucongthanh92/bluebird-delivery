<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\UserAddress;
use Modules\UserManagement\Repositories\AddressRepository;
use Tests\Unit\UnitTestCase;

class AddressRepositoryTest extends UnitTestCase
{
    public function test_update_and_destroy(): void
    {
        /** @var AddressRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(AddressRepository::class, [new UserAddress()])->makePartial();
        $model = Mockery::mock(UserAddress::class)->makePartial();
        $model->shouldReceive('save')->once();
        $model->shouldReceive('delete')->once();
        $repo->shouldReceive('getBy')->twice()->andReturn($model);

        $this->assertSame($model, $repo->update(['user_id' => 'u1', 'address' => 'a'], '1'));
        $this->assertSame($model, $repo->destroy('1'));
    }
}
