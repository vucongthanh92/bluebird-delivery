<?php

namespace Tests\Unit\UserManagement\Repository;

use Illuminate\Support\Facades\File;
use Tests\Unit\UnitTestCase;

class UserManagementEloquentRepositoryBindingsTest extends UnitTestCase
{
    public function test_user_management_repository_interfaces_are_bound_to_eloquent_implementations(): void
    {
        $repositoriesPath = base_path('Modules/UserManagement/Repository/Eloquent');
        $repositoryInterfacePath = base_path('Modules/UserManagement/Repository');

        foreach (File::files($repositoriesPath) as $file) {
            $filename = pathinfo($file, PATHINFO_FILENAME);
            $interfaceName = $filename . 'Interface';
            $interfacePath = $repositoryInterfacePath . DIRECTORY_SEPARATOR . $interfaceName . '.php';

            if (!File::exists($interfacePath)) {
                continue;
            }

            $interface = 'Modules\\UserManagement\\Repository\\' . $interfaceName;
            $repository = 'Modules\\UserManagement\\Repository\\Eloquent\\' . $filename;

            $this->assertTrue($this->app->bound($interface), "Missing container binding for {$interface}");

            $resolved = $this->app->make($interface);

            $this->assertInstanceOf($repository, $resolved);
            $this->assertInstanceOf($interface, $resolved);
        }
    }
}
