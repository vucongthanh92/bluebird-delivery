<?php

namespace Tests\Unit\UserManagement\Repository;

use Modules\UserManagement\Entities\LoyaltyPointsHistory;
use Modules\UserManagement\Repositories\LoyaltyPointsHistoryRepository;
use Tests\Unit\UnitTestCase;
use TypeError;

class LoyaltyPointsHistoryRepositoryTest extends UnitTestCase
{
    public function test_update_throws_type_error(): void
    {
        $repo = new LoyaltyPointsHistoryRepository(new LoyaltyPointsHistory());

        $this->expectException(TypeError::class);
        $repo->update([], '1');
    }
}
