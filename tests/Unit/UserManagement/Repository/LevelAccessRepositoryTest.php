<?php

namespace Tests\Unit\UserManagement\Repository;

use Mockery;
use Modules\UserManagement\Entities\LevelAccess;
use Modules\UserManagement\Repositories\LevelAccessRepository;
use Tests\Unit\UnitTestCase;
use TypeError;

class LevelAccessRepositoryTest extends UnitTestCase
{
    public function test_update_and_destroy_type_error_for_unimplemented_destroy(): void
    {
        $item = Mockery::mock(LevelAccess::class)->makePartial();
        $query = Mockery::mock();
        $levelAccessModel = new class extends LevelAccess {
            public static $queryMock;

            public static function query()
            {
                return self::$queryMock;
            }
        };

        $levelAccessModel::$queryMock = $query;
        $query->shouldReceive('updateOrCreate')->once()->andReturn($item);
        $repoUpdate = new LevelAccessRepository($levelAccessModel);

        $this->assertSame($item, $repoUpdate->update([
            'id' => 'l1',
            'name' => 'trip',
            'value' => 10,
            'user_type' => DRIVER,
        ], '1'));

        $repoDestroy = new LevelAccessRepository(new LevelAccess());
        $this->expectException(TypeError::class);
        $repoDestroy->destroy('1');
    }
}
