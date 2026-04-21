<?php

namespace Tests\Unit\TripManagement\Http\Controllers;

require_once __DIR__ . '/../../../../Helpers/TripRequestNewDriverControllerFunctionsMock.php';

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Modules\FareManagement\Service\Interface\ParcelFareServiceInterface;
use Modules\FareManagement\Service\Interface\ParcelFareWeightServiceInterface;
use Modules\FareManagement\Service\Interface\TripFareServiceInterface;
use Modules\PromotionManagement\Service\Interface\CouponSetupServiceInterface;
use Modules\ReviewModule\Service\Interface\ReviewServiceInterface;
use Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestController;
use Modules\TripManagement\Service\Interface\FareBiddingServiceInterface;
use Modules\TripManagement\Service\Interface\RecentAddressServiceInterface;
use Modules\TripManagement\Service\Interface\RejectedDriverRequestServiceInterface;
use Modules\TripManagement\Service\Interface\TempTripNotificationServiceInterface;
use Modules\TripManagement\Service\Interface\TripRequestCoordinateServiceInterface;
use Modules\TripManagement\Service\Interface\TripRequestServiceInterface;
use Modules\TripManagement\Service\Interface\TripRequestTimeServiceInterface;
use Modules\UserManagement\Service\Interface\DriverDetailServiceInterface;
use Modules\UserManagement\Service\Interface\UserLastLocationServiceInterface;
use Modules\UserManagement\Service\Interface\UserServiceInterface;
use Modules\ZoneManagement\Service\Interface\ZoneServiceInterface;
use Tests\Unit\UnitTestCase;

class ApiNewDriverTripRequestControllerTest extends UnitTestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        unset($GLOBALS['__trip_new_driver_get_cache'], $GLOBALS['__trip_new_driver_auth_mock']);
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
            $deps['userLastLocationService'] ?? Mockery::mock(UserLastLocationServiceInterface::class),
            $deps['userService'] ?? Mockery::mock(UserServiceInterface::class),
            $deps['driverDetailService'] ?? Mockery::mock(DriverDetailServiceInterface::class),
            $deps['rejectedDriverRequestService'] ?? Mockery::mock(RejectedDriverRequestServiceInterface::class),
            $deps['couponService'] ?? Mockery::mock(CouponSetupServiceInterface::class),
            $deps['zoneService'] ?? Mockery::mock(ZoneServiceInterface::class),
            $deps['tripFareService'] ?? Mockery::mock(TripFareServiceInterface::class),
            $deps['parcelFareWeightService'] ?? Mockery::mock(ParcelFareWeightServiceInterface::class),
            $deps['parcelFareService'] ?? Mockery::mock(ParcelFareServiceInterface::class),
            $deps['recentAddressService'] ?? Mockery::mock(RecentAddressServiceInterface::class),
            $deps['reviewService'] ?? Mockery::mock(ReviewServiceInterface::class),
            $deps['tripRequestTimeService'] ?? Mockery::mock(TripRequestTimeServiceInterface::class),
            $deps['tripRequestCoordinateService'] ?? Mockery::mock(TripRequestCoordinateServiceInterface::class),
        );
    }

    private function makeAuthUser(array $overrides = []): object
    {
        $user = (object)[
            'id' => 'd1',
            'driverDetails' => (object)['availability_status' => 'available', 'is_online' => 1],
            'vehicle' => (object)['id' => 'v1', 'category_id' => 'c1'],
            'lastLocations' => (object)['latitude' => 10.0, 'longitude' => 106.0],
        ];

        foreach ($overrides as $key => $value) {
            $user->{$key} = $value;
        }

        return $user;
    }

    public function test_request_action_returns_403_when_driver_unavailable_or_offline(): void
    {
        $user = $this->makeAuthUser([
            'driverDetails' => (object)['availability_status' => 'unavailable', 'is_online' => 0],
        ]);
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($this->fakeModel(['id' => 't1']));

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->requestAction(Request::create('/driver/request-action', 'POST', ['trip_request_id' => 't1', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_request_action_returns_403_when_trip_cached_accepted_by_other_driver(): void
    {
        $user = $this->makeAuthUser(['id' => 'd1']);
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(ACCEPTED);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($this->fakeModel(['id' => 't1', 'driver_id' => 'd2']));

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->requestAction(Request::create('/driver/request-action', 'POST', ['trip_request_id' => 't1', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_request_action_returns_200_when_trip_cached_accepted_by_same_driver(): void
    {
        $user = $this->makeAuthUser(['id' => 'd1']);
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(ACCEPTED);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($this->fakeModel(['id' => 't1', 'driver_id' => 'd1']));

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->requestAction(Request::create('/driver/request-action', 'POST', ['trip_request_id' => 't1', 'action' => ACCEPTED]));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_request_action_returns_403_when_trip_not_found(): void
    {
        $user = $this->makeAuthUser();
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn(null);

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->requestAction(Request::create('/driver/request-action', 'POST', ['trip_request_id' => 't1', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_request_action_returns_403_when_trip_belongs_to_different_driver(): void
    {
        $user = $this->makeAuthUser(['id' => 'd1']);
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($this->fakeModel(['id' => 't1', 'driver_id' => 'd2']));

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->requestAction(Request::create('/driver/request-action', 'POST', ['trip_request_id' => 't1', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_request_action_rejected_path_creates_rejected_record_and_returns_200(): void
    {
        $user = $this->makeAuthUser();
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);
        $GLOBALS['__trip_new_driver_get_cache'] = ['bid_on_fare' => 0];

        $trip = $this->fakeModel(['id' => 't1', 'driver_id' => null]);
        $temp = Mockery::mock(Model::class)->makePartial();
        $temp->shouldReceive('delete')->once();

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);
        $tempService = Mockery::mock(TempTripNotificationServiceInterface::class);
        $tempService->shouldReceive('findOneBy')->once()->andReturn($temp);
        $rejectedService = Mockery::mock(RejectedDriverRequestServiceInterface::class);
        $rejectedService->shouldReceive('create')->once();

        $controller = $this->makeController([
            'tripRequestService' => $tripService,
            'tempTripNotificationService' => $tempService,
            'rejectedDriverRequestService' => $rejectedService,
        ]);
        $response = $controller->requestAction(Request::create('/driver/request-action', 'POST', ['trip_request_id' => 't1', 'action' => 'rejected']));

        $this->assertSame(200, $response->getStatusCode());
    }

    public function test_request_action_accepted_returns_403_when_trip_already_cancelled(): void
    {
        $user = $this->makeAuthUser();
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        Cache::shouldReceive('get')->once()->with('t1')->andReturn(null);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($this->fakeModel(['id' => 't1', 'driver_id' => null, 'current_status' => 'cancelled']));
        $driverDetailService = Mockery::mock(DriverDetailServiceInterface::class);
        $driverDetailService->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([(object)['availability_status' => 'available']]));

        $controller = $this->makeController(['tripRequestService' => $tripService, 'driverDetailService' => $driverDetailService]);
        $response = $controller->requestAction(Request::create('/driver/request-action', 'POST', ['trip_request_id' => 't1', 'action' => ACCEPTED]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_ride_status_update_returns_403_when_trip_not_found(): void
    {
        $user = $this->makeAuthUser();
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn(null);

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->rideStatusUpdate(Request::create('/driver/trip-status', 'POST', ['trip_request_id' => 't1', 'status' => ONGOING]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_ride_status_update_returns_403_when_driver_mismatch(): void
    {
        $user = $this->makeAuthUser(['id' => 'd1']);
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($this->fakeModel([
            'id' => 't1',
            'current_status' => ACCEPTED,
            'driver_id' => 'd2',
            'is_paused' => 0,
        ]));

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->rideStatusUpdate(Request::create('/driver/trip-status', 'POST', ['trip_request_id' => 't1', 'status' => ONGOING]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_ride_status_update_returns_403_when_trip_paused(): void
    {
        $user = $this->makeAuthUser(['id' => 'd1']);
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($this->fakeModel([
            'id' => 't1',
            'current_status' => ACCEPTED,
            'driver_id' => 'd1',
            'is_paused' => 1,
        ]));

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->rideStatusUpdate(Request::create('/driver/trip-status', 'POST', ['trip_request_id' => 't1', 'status' => ONGOING]));

        $this->assertSame(403, $response->getStatusCode());
    }

    public function test_ride_status_update_success_returns_200_with_service_payload(): void
    {
        $user = $this->makeAuthUser(['id' => 'd1']);
        $GLOBALS['__trip_new_driver_auth_mock'] = new \Modules\TripManagement\Http\Controllers\Api\New\Driver\TripRequestDriverAuthMock($user, $user->id);

        $trip = $this->fakeModel([
            'id' => 't1',
            'current_status' => ACCEPTED,
            'driver_id' => 'd1',
            'is_paused' => 0,
        ]);
        $tripService = Mockery::mock(TripRequestServiceInterface::class);
        $tripService->shouldReceive('findOne')->once()->andReturn($trip);
        $tripService->shouldReceive('handleDriverStatusUpdate')->once()->andReturn(['ok' => true]);

        $controller = $this->makeController(['tripRequestService' => $tripService]);
        $response = $controller->rideStatusUpdate(Request::create('/driver/trip-status', 'POST', ['trip_request_id' => 't1', 'status' => ONGOING]));

        $this->assertSame(200, $response->getStatusCode());
    }
}
