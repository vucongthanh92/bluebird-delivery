<?php

namespace Tests\Unit\UserManagement\Http\Controllers\Api;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use Modules\UserManagement\Http\Controllers\Api\UserController;
use Modules\UserManagement\Repositories\UserLastLocationRepository;
use Modules\TripManagement\Repositories\TripRequestRepository;

class ApiUserControllerTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    private function makeController(array $deps = []): UserController
    {
        return new UserController(
            $deps['location'] ?? Mockery::mock(UserLastLocationRepository::class),
            $deps['tripRequest'] ?? Mockery::mock(TripRequestRepository::class),
        );
    }

    /**
     * 01. storeLastLocation - validation fails (missing fields) → 400
     */
    public function test_store_last_location_validation_fails_returns_400(): void
    {
        $controller = $this->makeController();
        $request = Request::create('/', 'POST', []);

        $response = $controller->storeLastLocation($request);
        $this->assertSame(400, $response->getStatusCode());
    }

    /**
     * 02. storeLastLocation - valid input with user_id → 200
     */
    public function test_store_last_location_success_returns_200(): void
    {
        $locationRepo = Mockery::mock(UserLastLocationRepository::class);
        $locationRepo->shouldReceive('updateOrCreate')->once();

        $controller = $this->makeController(['location' => $locationRepo]);
        $request = Request::create('/', 'POST', [
            'user_id'   => 'user-1',
            'type'      => 'driver',
            'latitude'  => '10.822',
            'longitude' => '106.63',
            'zone_id'   => 'zone-1',
        ]);

        $response = $controller->storeLastLocation($request);
        $this->assertSame(200, $response->getStatusCode());
    }

    /**
     * 03. getLastLocation - trip not found → 403
     */
    public function test_get_last_location_trip_not_found_returns_403(): void
    {
        $tripRepo = Mockery::mock(TripRequestRepository::class);
        $tripRepo->shouldReceive('getBy')->once()->andReturn(null);

        $controller = $this->makeController(['tripRequest' => $tripRepo]);
        $request = Request::create('/', 'GET', ['trip_request_id' => 'trip-1']);

        $response = $controller->getLastLocation($request);
        $this->assertSame(403, $response->getStatusCode());
    }
}
