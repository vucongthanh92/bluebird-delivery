<?php

namespace Tests\Unit\ParcelManagement\Http\Controllers\Api\New\Customer;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\ParcelManagement\Entities\ParcelWeight;
use Modules\ParcelManagement\Http\Controllers\Api\New\Customer\ParcelController;
use Modules\ParcelManagement\Service\Interface\ParcelWeightServiceInterface;
use Modules\VehicleManagement\Entities\VehicleModel;
use Modules\VehicleManagement\Service\Interface\VehicleCategoryServiceInterface;
use Modules\VehicleManagement\Service\Interface\VehicleModelServiceInterface;

class NewParcelControllerTest extends TestCase
{

    /**
     * ==========================================
     * ParcelController - NewParcelControllerTest
     * ==========================================
     * 01. Test vehicle list without zone returns 200
     * ==========================================
     */
    public function test_vehicle_list_missing_zone_returns_200(): void
    {
        $vehicleCategoryService = Mockery::mock(VehicleCategoryServiceInterface::class);
        $vehicleModelService = Mockery::mock(VehicleModelServiceInterface::class);
        $parcelWeightService = Mockery::mock(ParcelWeightServiceInterface::class);

        $controller = new ParcelController($vehicleCategoryService, $vehicleModelService, $parcelWeightService);
        $request = Request::create('/', 'GET', ['weight_id' => 'id-1']);

        $response = $controller->vehicleList($request);

        $this->assertEquals(200, $response->getStatusCode());
    }


    /**
     * ==========================================
     * ParcelController - NewParcelControllerTest
     * ==========================================
     * 02. Test vehicle list missing weight returns 403
     * ==========================================
     */
    public function test_vehicle_list_missing_weight_returns_403(): void
    {
        $vehicleCategoryService = Mockery::mock(VehicleCategoryServiceInterface::class);
        $vehicleModelService = Mockery::mock(VehicleModelServiceInterface::class);
        $parcelWeightService = Mockery::mock(ParcelWeightServiceInterface::class);
        $parcelWeightService->shouldReceive('findOne')->once()->andReturn(null);

        $controller = new ParcelController($vehicleCategoryService, $vehicleModelService, $parcelWeightService);
        $request = Request::create('/', 'GET', ['weight_id' => 'id-1']);
        $request->headers->set('zoneId', 'zone-1');

        $response = $controller->vehicleList($request);

        $this->assertEquals(403, $response->getStatusCode());
    }


    /**
     * ==========================================
     * ParcelController - NewParcelControllerTest
     * ==========================================
     * 03. Test vehicle list no models returns 403
     * ==========================================
     */
    public function test_vehicle_list_no_models_returns_403(): void
    {
        $vehicleCategoryService = Mockery::mock(VehicleCategoryServiceInterface::class);
        $vehicleModelService = Mockery::mock(VehicleModelServiceInterface::class);
        $vehicleModelService->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([]));
        $parcelWeightService = Mockery::mock(ParcelWeightServiceInterface::class);
        $parcelWeightService->shouldReceive('findOne')->once()->andReturn(new ParcelWeight(['max_weight' => 5]));

        $controller = new ParcelController($vehicleCategoryService, $vehicleModelService, $parcelWeightService);
        $request = Request::create('/', 'GET', ['weight_id' => 'id-1']);
        $request->headers->set('zoneId', 'zone-1');

        $response = $controller->vehicleList($request);

        $this->assertEquals(403, $response->getStatusCode());
    }


    /**
     * ==========================================
     * ParcelController - NewParcelControllerTest
     * ==========================================
     * 04. Test vehicle list success returns 200
     * ==========================================
     */
    public function test_vehicle_list_success_returns_200(): void
    {
        $vehicleCategoryService = Mockery::mock(VehicleCategoryServiceInterface::class);
        $vehicleCategoryService->shouldReceive('getBy')->once()->andReturn(new LengthAwarePaginator([], 0, 10, 1));
        $vehicleModelService = Mockery::mock(VehicleModelServiceInterface::class);
        $vehicleModelService->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([new VehicleModel()]));
        $parcelWeightService = Mockery::mock(ParcelWeightServiceInterface::class);
        $parcelWeightService->shouldReceive('findOne')->once()->andReturn(new ParcelWeight(['max_weight' => 5]));

        $controller = new ParcelController($vehicleCategoryService, $vehicleModelService, $parcelWeightService);
        $request = Request::create('/', 'GET', ['weight_id' => 'id-1', 'limit' => 10, 'offset' => 1]);
        $request->headers->set('zoneId', 'zone-1');

        $response = $controller->vehicleList($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
