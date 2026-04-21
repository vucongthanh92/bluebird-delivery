<?php

namespace Tests\Unit\ParcelManagement\Http\Controllers\Api\Customer;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\ParcelManagement\Http\Controllers\Api\Customer\ParcelController;
use Modules\ParcelManagement\Interfaces\ParcelWeightInterface;
use Modules\TripManagement\Interfaces\TripRequestInterfaces;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\User;
use Modules\VehicleManagement\Interfaces\VehicleCategoryInterface;
use Modules\VehicleManagement\Interfaces\VehicleModelInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class CustomerParcelControllerTest extends TestCase
{
    private function makeController($weight, $model, $category, $trip): ParcelController
    {
        return new ParcelController($weight, $model, $category, $trip);
    }

    public function test_vehicle_list_returns_array(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $weight->shouldReceive('getBy')->once()->andReturn((object) ['max_weight' => 5]);

        $model = Mockery::mock(VehicleModelInterface::class);
        $model->shouldReceive('getByComparison')->once()->andReturn([]);

        $category = Mockery::mock(VehicleCategoryInterface::class);
        $category->shouldReceive('get')->once()->andReturn(new LengthAwarePaginator([], 0, 10, 1));

        $trip = Mockery::mock(TripRequestInterfaces::class);

        $controller = $this->makeController($weight, $model, $category, $trip);

        $request = Request::create('/', 'GET', ['weight_id' => 'id-1']);
        $request->headers->set('zoneId', 'zone-1');

        $response = $controller->vehicleList($request);

        $this->assertIsArray($response);
    }

    public function test_order_details_returns_json(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);

        $tripRequest = TripRequest::query()->create([
            'ref_id' => 'TRIP-OD-1',
            'customer_id' => null,
            'estimated_fare' => 10,
            'estimated_distance' => 2.5,
            'payment_status' => 'unpaid',
            'current_status' => 'pending',
            'type' => 'parcel',
        ]);

        $trip->shouldReceive('getBy')->once()->andReturn($tripRequest);

        $controller = $this->makeController($weight, $model, $category, $trip);

        $response = $controller->orderDetails($tripRequest->id);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_order_list_validation_error(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'GET', []);

        $response = $controller->orderList($request);

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_order_list_success_returns_200(): void
    {
        $user = User::factory()->create();
        $tripRequest = TripRequest::query()->create([
            'ref_id' => 'TRIP-OL-1',
            'customer_id' => $user->id,
            'estimated_fare' => 10,
            'estimated_distance' => 2.5,
            'payment_status' => 'unpaid',
            'current_status' => 'pending',
            'type' => 'parcel',
        ]);

        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);
        $trip->shouldReceive('get')->once()->andReturn(TripRequest::query()->paginate(10));

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'GET', [
            'limit' => 10,
            'offset' => 1,
            'to' => '2024-12-31',
            'from' => '2024-01-01',
        ]);
        $request->setUserResolver(fn() => $user);

        $response = $controller->orderList($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_status_update_validation_error(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'POST', []);

        $response = $controller->statusUpdate($request);

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_status_update_success_returns_200(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);
        $trip->shouldReceive('updateRelationalTable')->once()->andReturn(true);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'POST', [
            'status' => 'completed',
            'trip_request_id' => 'id-1',
        ]);

        $response = $controller->statusUpdate($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_track_driver_validation_error(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'POST', []);

        $response = $controller->trackDriver($request);

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_track_driver_trip_not_found_returns_403(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);
        $trip->shouldReceive('getBy')->once()->andReturn(null);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'POST', ['trip_request_id' => 'id-1']);

        $response = $controller->trackDriver($request);

        $this->assertEquals(403, $response->getStatusCode());
    }

    public function test_track_driver_success_returns_200(): void
    {
        $tripRequest = TripRequest::query()->create([
            'ref_id' => 'TRIP-TD-1',
            'customer_id' => null,
            'estimated_fare' => 10,
            'estimated_distance' => 2.5,
            'payment_status' => 'unpaid',
            'current_status' => 'pending',
            'type' => 'parcel',
        ]);

        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);
        $trip->shouldReceive('getBy')->once()->andReturn($tripRequest);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'POST', ['trip_request_id' => $tripRequest->id]);

        $response = $controller->trackDriver($request);

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_suggested_vehicle_category_validation_error(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $trip = Mockery::mock(TripRequestInterfaces::class);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'GET', []);

        $response = $controller->suggestedVehicleCategory($request);

        $this->assertEquals(400, $response->getStatusCode());
    }

    public function test_suggested_vehicle_category_success_returns_200(): void
    {
        $weight = Mockery::mock(ParcelWeightInterface::class);
        $model = Mockery::mock(VehicleModelInterface::class);
        $category = Mockery::mock(VehicleCategoryInterface::class);
        $category->shouldReceive('get')->once()->andReturn(new LengthAwarePaginator([], 0, 10, 1));
        $trip = Mockery::mock(TripRequestInterfaces::class);

        $controller = $this->makeController($weight, $model, $category, $trip);
        $request = Request::create('/', 'GET', ['parcel_weight' => 10]);

        $response = $controller->suggestedVehicleCategory($request);

        $this->assertEquals(200, $response->getStatusCode());
    }
}
