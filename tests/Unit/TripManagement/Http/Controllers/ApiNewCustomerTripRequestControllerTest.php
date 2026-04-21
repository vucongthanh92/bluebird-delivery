<?php

namespace Tests\Unit\TripManagement\Http\Controllers;

require_once __DIR__ . '/../../../../Helpers/TripRequestNewCustomerControllerFunctionsMock.php';

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Modules\FareManagement\Service\Interface\ParcelFareServiceInterface;
use Modules\FareManagement\Service\Interface\ParcelFareWeightServiceInterface;
use Modules\FareManagement\Service\Interface\TripFareServiceInterface;
use Modules\PromotionManagement\Service\Interface\CouponSetupServiceInterface;
use Modules\TripManagement\Http\Controllers\Api\New\Customer\TripRequestController;
use Modules\TripManagement\Service\Interface\FareBiddingServiceInterface;
use Modules\TripManagement\Service\Interface\RecentAddressServiceInterface;
use Modules\TripManagement\Service\Interface\RejectedDriverRequestServiceInterface;
use Modules\TripManagement\Service\Interface\TempTripNotificationServiceInterface;
use Modules\TripManagement\Service\Interface\TripRequestServiceInterface;
use Modules\TripManagement\Service\Interface\TripRequestTimeServiceInterface;
use Modules\UserManagement\Interfaces\UserLastLocationInterface;
use Modules\UserManagement\Service\Interface\DriverDetailServiceInterface;
use Modules\UserManagement\Service\Interface\UserServiceInterface;
use Modules\ZoneManagement\Service\Interface\ZoneServiceInterface;
use Tests\Unit\UnitTestCase;

class ApiNewCustomerTripRequestControllerTest extends UnitTestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        unset($GLOBALS['__trip_new_customer_get_cache'], $GLOBALS['__trip_new_customer_auth_mock']);
        parent::tearDown();
    }

    private function fakeModel(array $attributes = []): Model
    {
        $model = new class extends Model {
            protected $guarded = [];
            public $timestamps = false;
        };
        $model->forceFill($attributes);
        return $model;
    }

    private function makeController(array $deps = []): TripRequestController
    {
        return new TripRequestController(
            $deps['tripRequestService'] ?? Mockery::mock(TripRequestServiceInterface::class),
            $deps['tempTripNotificationService'] ?? Mockery::mock(TempTripNotificationServiceInterface::class),
            $deps['fareBiddingService'] ?? Mockery::mock(FareBiddingServiceInterface::class),
            $deps['userLastLocation'] ?? Mockery::mock(UserLastLocationInterface::class),
            $deps['userService'] ?? Mockery::mock(UserServiceInterface::class),
            $deps['driverDetailService'] ?? Mockery::mock(DriverDetailServiceInterface::class),
            $deps['rejectedDriverRequestService'] ?? Mockery::mock(RejectedDriverRequestServiceInterface::class),
            $deps['couponService'] ?? Mockery::mock(CouponSetupServiceInterface::class),
            $deps['zoneService'] ?? Mockery::mock(ZoneServiceInterface::class),
            $deps['tripFareService'] ?? Mockery::mock(TripFareServiceInterface::class),
            $deps['parcelFareWeightService'] ?? Mockery::mock(ParcelFareWeightServiceInterface::class),
            $deps['parcelFareService'] ?? Mockery::mock(ParcelFareServiceInterface::class),
            $deps['recentAddressService'] ?? Mockery::mock(RecentAddressServiceInterface::class),
            $deps['tripRequestTimeService'] ?? Mockery::mock(TripRequestTimeServiceInterface::class),
        );
    }

    public function test_request_action_returns_update_when_trip_already_accepted_by_same_driver(): void
    {
        $trip = $this->fakeModel(['id' => 1, 'driver_id' => 2]);
        $driver = $this->fakeModel(['id' => 2]);
        $driver->driverDetails = (object)['availability_status' => 'available'];
        $driver->vehicle = (object)['id' => 99, 'category_id' => 10];

        Cache::shouldReceive('get')->once()->with(1)->andReturn(ACCEPTED);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('findOne')->once()->andReturn($driver);

        $controller = $this->makeController(['tripRequestService' => $tripService, 'userService' => $userService]);
        $response = $controller->requestAction(Request::create('/trip/request-action', 'POST', ['trip_request_id' => 1, 'driver_id' => 2, 'action' => ACCEPTED]));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_request_action_returns_403_when_driver_not_available_for_bid(): void
    {
        $trip = $this->fakeModel(['id' => 't1', 'driver_id' => null]);
        $driver = $this->fakeModel(['id' => 'd2']);
        $driver->driverDetails = (object)['availability_status' => 'on_trip'];

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('findOne')->once()->andReturn($driver);

        $controller = $this->makeController(['tripRequestService' => $tripService, 'userService' => $userService]);
        $response = $controller->requestAction(Request::create('/trip/request-action', 'POST', ['trip_request_id' => 't1', 'driver_id' => 'd2', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_request_action_returns_403_when_trip_not_found(): void
    {
        $driver = $this->fakeModel(['id' => 'd2']);
        $driver->driverDetails = (object)['availability_status' => 'available'];

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn(null);
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('findOne')->once()->andReturn($driver);

        $controller = $this->makeController(['tripRequestService' => $tripService, 'userService' => $userService]);
        $response = $controller->requestAction(Request::create('/trip/request-action', 'POST', ['trip_request_id' => 't1', 'driver_id' => 'd2', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_request_action_returns_403_when_driver_has_no_vehicle(): void
    {
        $trip = $this->fakeModel(['id' => 't1', 'driver_id' => null]);
        $driver = $this->fakeModel(['id' => 'd2']);
        $driver->driverDetails = (object)['availability_status' => 'available'];
        $driver->vehicle = null;

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('findOne')->once()->andReturn($driver);

        $controller = $this->makeController(['tripRequestService' => $tripService, 'userService' => $userService]);
        $response = $controller->requestAction(Request::create('/trip/request-action', 'POST', ['trip_request_id' => 't1', 'driver_id' => 'd2', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_request_action_rejected_returns_200(): void
    {
        $trip = $this->fakeModel(['id' => 't1', 'driver_id' => null]);
        $driver = $this->fakeModel(['id' => 'd2']);
        $driver->driverDetails = (object)['availability_status' => 'available'];
        $driver->vehicle = (object)['id' => 'v1', 'category_id' => 'c1'];

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);
        $userService = Mockery::mock(UserServiceInterface::class);
        $userService->shouldReceive('findOne')->once()->andReturn($driver);

        $controller = $this->makeController(['tripRequestService' => $tripService, 'userService' => $userService]);
        $response = $controller->requestAction(Request::create('/trip/request-action', 'POST', ['trip_request_id' => 't1', 'driver_id' => 'd2', 'action' => 'rejected']));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_ride_status_update_returns_403_when_trip_not_found(): void
    {
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn(null);

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->rideStatusUpdate('t1', Request::create('/trip/status', 'POST', ['status' => ONGOING, 'trip_request_id' => 't1']));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_ride_status_update_returns_403_when_trip_cancelled(): void
    {
        $trip = $this->fakeModel(['id' => 't1', 'current_status' => 'cancelled']);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->rideStatusUpdate('t1', Request::create('/trip/status', 'POST', ['status' => ONGOING, 'trip_request_id' => 't1']));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_ride_status_update_returns_403_when_trip_is_paused(): void
    {
        $trip = $this->fakeModel(['id' => 't1', 'current_status' => ACCEPTED, 'is_paused' => 1]);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);
        $tripService->shouldReceive('handleCancelledTrip')->once();

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->rideStatusUpdate('t1', Request::create('/trip/status', 'POST', ['status' => 'cancelled', 'trip_request_id' => 't1']));

        $this->assertSame(403, $response->getStatusCode());
    }
}
