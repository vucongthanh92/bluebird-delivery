<?php

namespace Tests\Unit\VehicleManagement\Entities;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Modules\VehicleManagement\Entities\Vehicle;
use Modules\VehicleManagement\Entities\VehicleBrand;
use Modules\VehicleManagement\Entities\VehicleCategory;
use Modules\VehicleManagement\Entities\VehicleModel;
use Tests\Unit\UnitTestCase;

class VehicleEntitiesTest extends UnitTestCase
{
    public function test_vehicle_category_model_shape(): void
    {
        $model = new VehicleCategory();
        $model->is_active = 1;

        $this->assertContains('name', $model->getFillable());
        $this->assertIsBool($model->is_active);
        $this->assertInstanceOf(HasMany::class, $model->vehicles());
        $this->assertInstanceOf(HasMany::class, $model->tripFares());
        $this->assertInstanceOf(MorphMany::class, $model->logs());
    }

    public function test_vehicle_brand_model_shape(): void
    {
        $model = new VehicleBrand();
        $model->is_active = 1;

        $this->assertContains('name', $model->getFillable());
        $this->assertIsBool($model->is_active);
        $this->assertInstanceOf(HasMany::class, $model->vehicles());
        $this->assertInstanceOf(HasMany::class, $model->vehicleModels());
        $this->assertInstanceOf(MorphMany::class, $model->logs());
    }

    public function test_vehicle_model_model_shape(): void
    {
        $model = new VehicleModel();
        $model->is_active = 1;
        $model->seat_capacity = '4';
        $model->maximum_weight = '123.5';

        $this->assertContains('brand_id', $model->getFillable());
        $this->assertIsBool($model->is_active);
        $this->assertIsInt($model->seat_capacity);
        $this->assertIsFloat($model->maximum_weight);
        $this->assertInstanceOf(HasMany::class, $model->vehicles());
        $this->assertInstanceOf(BelongsTo::class, $model->brand());
        $this->assertInstanceOf(MorphMany::class, $model->logs());
    }

    public function test_vehicle_model_shape(): void
    {
        $model = new Vehicle();
        $model->documents = ['a.pdf'];
        $model->is_active = 1;

        $this->assertContains('licence_plate_number', $model->getFillable());
        $this->assertIsArray($model->documents);
        $this->assertIsBool($model->is_active);
        $this->assertInstanceOf(BelongsTo::class, $model->brand());
        $this->assertInstanceOf(BelongsTo::class, $model->model());
        $this->assertInstanceOf(BelongsTo::class, $model->category());
        $this->assertInstanceOf(BelongsTo::class, $model->driver());
        $this->assertInstanceOf(HasMany::class, $model->tripFares());
        $this->assertInstanceOf(MorphMany::class, $model->logs());
    }
}

