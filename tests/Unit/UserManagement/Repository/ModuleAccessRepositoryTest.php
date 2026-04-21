<?php

namespace Tests\Unit\UserManagement\Repository;

use Modules\UserManagement\Entities\ModuleAccess;
use Modules\UserManagement\Repositories\ModuleAccessRepository;
use Tests\Unit\UnitTestCase;
use TypeError;

class ModuleAccessRepositoryTest extends UnitTestCase
{
    public function test_unimplemented_methods_throw_type_error(): void
    {
        $repo = new ModuleAccessRepository(new ModuleAccess());

        $this->expectException(TypeError::class);
        $repo->update([], '1');
    }
}
