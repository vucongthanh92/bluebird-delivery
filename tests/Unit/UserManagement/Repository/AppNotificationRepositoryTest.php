<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\AppNotification;
use Modules\UserManagement\Entities\UserAddress;
use Modules\UserManagement\Repositories\AppNotificationRepository;
use Tests\Unit\UnitTestCase;

class AppNotificationRepositoryTest extends UnitTestCase
{
    public function test_update_and_destroy(): void
    {
        /** @var AppNotificationRepository&\Mockery\MockInterface $repo */
        $repo = Mockery::mock(AppNotificationRepository::class, [new UserAddress(), new AppNotification()])->makePartial();
        $model = Mockery::mock(UserAddress::class)->makePartial();
        $model->shouldReceive('save')->once();
        $model->shouldReceive('delete')->once();
        $repo->shouldReceive('getBy')->twice()->andReturn($model);

        $this->assertSame($model, $repo->update([
            'user_id' => 'u1',
            'latitude' => 1,
            'longitude' => 2,
            'address' => 'x',
            'address_label' => 'home',
        ], '1'));
        $this->assertSame($model, $repo->destroy('1'));
    }
}
