<?php

namespace Tests\Unit\VehicleManagement\Repository;

use Modules\VehicleManagement\Entities\Vehicle;
use Modules\VehicleManagement\Entities\VehicleBrand;
use Modules\VehicleManagement\Entities\VehicleCategory;
use Modules\VehicleManagement\Entities\VehicleModel;
use Modules\VehicleManagement\Repository\Eloquent\VehicleBrandRepository;
use Modules\VehicleManagement\Repository\Eloquent\VehicleCategoryRepository;
use Modules\VehicleManagement\Repository\Eloquent\VehicleModelRepository;
use Modules\VehicleManagement\Repository\Eloquent\VehicleRepository;
use Tests\Unit\UnitTestCase;

class VehicleRepositoriesTest extends UnitTestCase
{
    public function test_vehicle_category_repository_constructs(): void
    {
        $repo = new VehicleCategoryRepository(new VehicleCategory());
        $this->assertInstanceOf(VehicleCategoryRepository::class, $repo);
    }

    public function test_vehicle_brand_repository_constructs(): void
    {
        $repo = new VehicleBrandRepository(new VehicleBrand());
        $this->assertInstanceOf(VehicleBrandRepository::class, $repo);
    }

    public function test_vehicle_model_repository_constructs(): void
    {
        $repo = new VehicleModelRepository(new VehicleModel());
        $this->assertInstanceOf(VehicleModelRepository::class, $repo);
    }

    public function test_vehicle_repository_constructs(): void
    {
        $repo = new VehicleRepository(new Vehicle());
        $this->assertInstanceOf(VehicleRepository::class, $repo);
    }
}

