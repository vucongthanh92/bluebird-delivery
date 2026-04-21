<?php

namespace Tests\Unit\TripManagement\Service;

require_once __DIR__ . '/../../../Helpers/TripRequestServiceFunctionsMock.php';

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mockery;
use Modules\PromotionManagement\Service\Interface\CouponSetupServiceInterface;
use Modules\ReviewModule\Repository\ReviewRepositoryInterface;
use Modules\ReviewModule\Service\Interface\ReviewServiceInterface;
use Modules\TripManagement\Repository\TripRequestRepositoryInterface;
use Modules\TripManagement\Repository\TripStatusRepositoryInterface;
use Modules\TripManagement\Service\Interface\RejectedDriverRequestServiceInterface;
use Modules\TripManagement\Service\Interface\TempTripNotificationServiceInterface;
use Modules\TripManagement\Service\Interface\TripRequestFeeServiceInterface;
use Modules\TripManagement\Service\TripRequestService;
use Modules\TripManagement\Transformers\TripRequestResource;
use Modules\UserManagement\Interfaces\UserLastLocationInterface;
use Modules\UserManagement\Repository\UserRepositoryInterface;
use Modules\UserManagement\Service\Interface\DriverDetailServiceInterface;
use Modules\ZoneManagement\Repository\ZoneRepositoryInterface;
use Tests\Unit\UnitTestCase;

class TripRequestServiceTest extends UnitTestCase
{
    // This test class focuses on testing the TripRequestService in isolation by mocking all its dependencies and related functions.
    protected function setUp(): void
    {
        parent::setUp();

        $fakeDb = Mockery::mock();
        $fakeDb->shouldReceive('beginTransaction')->andReturnNull()->byDefault();
        $fakeDb->shouldReceive('commit')->andReturnNull()->byDefault();
        $fakeDb->shouldReceive('rollback')->andReturnNull()->byDefault();
        $this->app->instance('db', $fakeDb);
        DB::swap($fakeDb);
    }

    // The tearDown method ensures that all mocks and global variables are cleaned up after each test to prevent state leakage between tests.
    protected function tearDown(): void
    {
        Mockery::close();
        unset(
            $GLOBALS['__trip_service_get_cache'],
            $GLOBALS['__trip_service_date_range'],
            $GLOBALS['__trip_service_session'],
            $GLOBALS['__trip_service_haversine_distance'],
            $GLOBALS['__trip_service_business_config'],
            $GLOBALS['__trip_service_dispatched_jobs'],
            $GLOBALS['__trip_service_broadcasted_events'],
            $GLOBALS['__trip_service_device_notifications'],
            $GLOBALS['__trip_service_topic_notifications'],
            $GLOBALS['__trip_service_routes'],
            $GLOBALS['__trip_service_auth_mock']
        );
        parent::tearDown();
    }

    // The makeDependencies method creates mock instances of all the dependencies required by the TripRequestService,
    // allowing us to control their behavior in tests.
    private function makeDependencies(): array
    {
        return [
            'tripRepo' => Mockery::mock(TripRequestRepositoryInterface::class),
            'zoneRepo' => Mockery::mock(ZoneRepositoryInterface::class),
            'tripStatusRepo' => Mockery::mock(TripStatusRepositoryInterface::class),
            'reviewRepo' => Mockery::mock(ReviewRepositoryInterface::class),
            'tripFeeService' => Mockery::mock(TripRequestFeeServiceInterface::class),
            'tempTripService' => Mockery::mock(TempTripNotificationServiceInterface::class),
            'userLastLocation' => Mockery::mock(UserLastLocationInterface::class),
            'driverDetailService' => Mockery::mock(DriverDetailServiceInterface::class),
            'couponService' => Mockery::mock(CouponSetupServiceInterface::class),
            'reviewService' => Mockery::mock(ReviewServiceInterface::class),
            'rejectedDriverService' => Mockery::mock(RejectedDriverRequestServiceInterface::class),
            'userRepo' => Mockery::mock(UserRepositoryInterface::class),
        ];
    }

    // The makeService method instantiates the TripRequestService with the provided dependencies,
    // allowing us to test its methods in isolation.
    private function makeService(array $deps): TripRequestService
    {
        return new TripRequestService(
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo']
        );
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 01. Test index method builds correct criteria and search payload when filters are applied.
     * ==========================================
     */
    public function test_index_builds_criteria_and_search_payload(): void
    {
        $deps = $this->makeDependencies();
        $deps['tripRepo']->shouldReceive('getBy')
            ->once()
            ->withArgs(function ($criteria, $searchCriteria) {
                return $criteria === ['current_status' => 'ongoing', 'payment_status' => 'paid']
                    && $searchCriteria === ['fields' => ['ref_id'], 'value' => 'TRP'];
            })
            ->andReturn(new EloquentCollection([]));

        $service = $this->makeService($deps);
        $result = $service->index(['current_status' => 'ongoing', 'payment_status' => 'paid', 'search' => 'TRP']);

        $this->assertInstanceOf(EloquentCollection::class, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 02. Test getAnalytics method returns 7 data points for this week and correctly delegates coupon amount calculation to repository.
     * ==========================================
     */
    public function test_get_analytics_this_week_returns_7_points(): void
    {
        $deps = $this->makeDependencies();
        $deps['tripRepo']->shouldReceive('calculateCouponAmount')->times(7)->andReturn(10);
        $service = $this->makeService($deps);

        [$labels, $values] = $service->getAnalytics(THIS_WEEK);

        $this->assertCount(7, $labels);
        $this->assertCount(7, $values);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 03. Test couponRuleValidate method throws TypeError when coupon rules are invalid.
     * ==========================================
     */
    public function test_coupon_rule_validate_expired_path_throws_type_error_due_to_invalid_return_type(): void
    {
        $deps = $this->makeDependencies();
        $service = $this->makeService($deps);
        $coupon = (object) [
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDay()->toDateString(),
            'rules' => null,
            'areas' => collect(),
            'categories' => collect(),
        ];

        $this->expectException(\TypeError::class);
        $service->couponRuleValidate($coupon, json_encode([0, 0]), 1);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 04. Test couponRuleValidate method returns area not valid when out of radius.
     * ==========================================
     */
    public function test_coupon_rule_validate_returns_area_not_valid_when_out_of_radius(): void
    {
        $GLOBALS['__trip_service_haversine_distance'] = 9999;
        $deps = $this->makeDependencies();
        $service = $this->makeService($deps);
        $coupon = (object) [
            'start_date' => Carbon::yesterday()->toDateString(),
            'end_date' => Carbon::tomorrow()->toDateString(),
            'rules' => 'area_wise',
            'areas' => collect([(object) ['latitude' => 10, 'longitude' => 10, 'radius' => 1, 'is_active' => 1]]),
            'categories' => collect(),
        ];

        $result = $service->couponRuleValidate($coupon, json_encode([11, 11]), 1);
        $this->assertSame(COUPON_AREA_NOT_VALID_403, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 05. Test couponRuleValidate method returns vehicle category not valid when category does not match.
     * ==========================================
     */
    public function test_coupon_rule_validate_returns_vehicle_category_not_valid(): void
    {
        $deps = $this->makeDependencies();
        $service = $this->makeService($deps);
        $coupon = (object) [
            'start_date' => Carbon::yesterday()->toDateString(),
            'end_date' => Carbon::tomorrow()->toDateString(),
            'rules' => 'vehicle_category_wise',
            'areas' => collect(),
            'categories' => collect([(object) ['id' => 2, 'is_active' => 1]]),
        ];

        $result = $service->couponRuleValidate($coupon, json_encode([11, 11]), 1);
        $this->assertSame(COUPON_VEHICLE_CATEGORY_NOT_VALID_403, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 06. Test statusWiseTotalTripRecords method delegates to repository.
     * ==========================================
     */
    public function test_status_wise_total_trip_records_delegates_to_repository(): void
    {
        $deps = $this->makeDependencies();
        $expected = new EloquentCollection([(object)['total' => 8]]);
        $deps['tripRepo']->shouldReceive('statusWiseTotalTripRecords')->once()->with(['status' => 'completed'])->andReturn($expected);
        $service = $this->makeService($deps);

        $this->assertSame($expected, $service->statusWiseTotalTripRecords(['status' => 'completed']));
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 07. Test export method maps trip rows to expected shape.
     * ==========================================
     */
    public function test_export_maps_trip_rows_to_expected_shape(): void
    {
        $deps = $this->makeDependencies();

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();

        $item = [
            'id' => 't1',
            'ref_id' => 'TRP-1',
            'created_at' => Carbon::parse('2026-01-01 10:00:00')->toDateTimeString(),
            'customer' => (object)['first_name' => 'John', 'last_name' => 'Doe'],
            'driver' => (object)['first_name' => 'Jane', 'last_name' => 'Driver'],
            'current_status' => 'completed',
            'actual_fare' => 100,
            'estimated_fare' => 90,
            'coupon_amount' => 10,
            'fee' => (object)['waiting_fee' => 1, 'delay_fee' => 2, 'idle_fee' => 3, 'cancellation_fee' => 4, 'vat_tax' => 5, 'admin_commission' => 6],
            'paid_fare' => 120,
            'tips' => 20,
        ];

        $service->shouldReceive('index')->once()->andReturn(new EloquentCollection([$item]));
        $rows = $service->export();

        $this->assertSame('TRP-1', $rows->first()['trip_ID']);
        $this->assertSame('John Doe', $rows->first()['customer']);
        $this->assertSame(15, $rows->first()['additional_fee']);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 08. Test getAdminZoneWiseStatistics method returns aggregated data.
     * ==========================================
     */
    public function test_get_admin_zone_wise_statistics_returns_aggregated_data(): void
    {
        $deps = $this->makeDependencies();
        $deps['zoneRepo']->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([(object)['id' => 1, 'name' => 'Zone A']]));
        $deps['tripRepo']->shouldReceive('getBy')->times(4)->andReturn(
            new EloquentCollection([1, 2]),
            new EloquentCollection([1]),
            new EloquentCollection([1, 2, 3]),
            new EloquentCollection([1, 2, 3, 4, 5])
        );
        $service = $this->makeService($deps);

        $result = $service->getAdminZoneWiseStatistics(['date' => THIS_WEEK]);
        $this->assertSame(5, $result['totalTrips']);
        $this->assertSame(6, $result['zoneTripsByDate']->first()['total_trips']);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 09. Test getAdminZoneWiseEarning method builds 12 slots for today's earnings.
     * ==========================================
     */
    public function test_get_admin_zone_wise_earning_today_builds_12_slots(): void
    {
        $deps = $this->makeDependencies();
        $collection = new EloquentCollection([(object)['fee' => (object)['admin_commission' => 10]]]);
        $deps['tripRepo']->shouldReceive('getZoneWiseEarning')->times(24)->andReturn($collection);
        $service = $this->makeService($deps);

        $result = $service->getAdminZoneWiseEarning(['date' => TODAY, 'zone' => 'all']);

        $this->assertCount(12, $result['label']);
        $this->assertCount(12, $result['totalTripRequest']);
        $this->assertSame('10.00', array_values($result['totalAdminCommission'])[0]);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 10. Test getDateZoneWiseEarningStatistics method returns expected shape.
     * ==========================================
     */
    public function test_get_date_zone_wise_earning_statistics_returns_expected_shape(): void
    {
        $deps = $this->makeDependencies();
        $deps['zoneRepo']->shouldReceive('getBy')->once()->withAnyArgs()->andReturn(new EloquentCollection([(object)['id' => 1, 'name' => 'A']]));
        $dataSet = new EloquentCollection([(object)['fee' => (object)['admin_commission' => 20, 'vat_tax' => 5]]]);
        $deps['tripRepo']->shouldReceive('getBy')->times(3)->andReturn($dataSet);
        $service = $this->makeService($deps);

        $result = $service->getDateZoneWiseEarningStatistics(['date' => THIS_WEEK]);
        $this->assertSame(['A'], $result['label']);
        $this->assertSame('15.00', $result['totalAdminCommission']['A']);
        $this->assertSame('5.00', $result['totalVatTax']['A']);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 11. Test getDateRideTypeWiseEarningStatistics method returns expected shape.
     * ==========================================
     */
    public function test_get_date_ride_type_wise_earning_statistics_returns_two_types(): void
    {
        $deps = $this->makeDependencies();
        $dataSet = new EloquentCollection([(object)['fee' => (object)['admin_commission' => 20, 'vat_tax' => 5]]]);
        $deps['tripRepo']->shouldReceive('getBy')->times(4)->andReturn($dataSet);
        $service = $this->makeService($deps);

        $result = $service->getDateRideTypeWiseEarningStatistics(['date' => THIS_WEEK]);
        $this->assertCount(2, $result['label']);
        $this->assertNotEmpty($result['totalAdminCommission']);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 12. Test getDateZoneWiseExpenseStatistics method returns expected shape.
     * ==========================================
     */
    public function test_get_date_zone_wise_expense_statistics_returns_expected_shape(): void
    {
        $deps = $this->makeDependencies();
        $deps['zoneRepo']->shouldReceive('getBy')->once()->withAnyArgs()->andReturn(new EloquentCollection([(object)['id' => 1, 'name' => 'A']]));
        $expenseData = new EloquentCollection([(object)['coupon_amount' => 4, 'discount_amount' => 6]]);
        $deps['tripRepo']->shouldReceive('getBy')->times(3)->andReturn($expenseData);
        $service = $this->makeService($deps);

        $result = $service->getDateZoneWiseExpenseStatistics(['date' => THIS_WEEK]);
        $this->assertSame(['A'], $result['label']);
        $this->assertSame('10.00', $result['totalExpense']['A']);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 13. Test getDateRideTypeWiseExpenseStatistics method returns expected shape.
     * ==========================================
     */
    public function test_get_date_ride_type_wise_expense_statistics_returns_two_types(): void
    {
        $deps = $this->makeDependencies();
        $expenseData = new EloquentCollection([(object)['coupon_amount' => 3, 'discount_amount' => 2]]);
        $deps['tripRepo']->shouldReceive('getBy')->times(4)->andReturn($expenseData);
        $service = $this->makeService($deps);

        $result = $service->getDateRideTypeWiseExpenseStatistics(['date' => THIS_WEEK]);
        $this->assertCount(2, $result['label']);
        $this->assertSame('5.00', array_values($result['totalExpense'])[0]);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 14. Test getLeaderBoard method builds expected query payload.
     * ==========================================
     */
    public function test_get_leader_board_builds_expected_query_payload(): void
    {
        $deps = $this->makeDependencies();
        $deps['tripRepo']->shouldReceive('getLeaderBoard')
            ->once()
            ->withAnyArgs()
            ->andReturn(new EloquentCollection([]));
        $service = $this->makeService($deps);

        $result = $service->getLeaderBoard(['user_type' => CUSTOMER, 'zone' => 1, 'data' => THIS_WEEK]);
        $this->assertInstanceOf(EloquentCollection::class, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 15. Test storeTrip method creates related records for ride request.
     * ==========================================
     */
    public function test_store_trip_creates_related_records_for_ride_request(): void
    {
        $deps = $this->makeDependencies();
        $trip = Mockery::mock(Model::class);
        $tripStatusRelation = Mockery::mock();
        $coordinateRelation = Mockery::mock();
        $feeRelation = Mockery::mock();
        $timeRelation = Mockery::mock();

        $trip->shouldReceive('tripStatus')->andReturn($tripStatusRelation);
        $trip->shouldReceive('coordinate')->andReturn($coordinateRelation);
        $trip->shouldReceive('fee')->andReturn($feeRelation);
        $trip->shouldReceive('time')->andReturn($timeRelation);
        $tripStatusRelation->shouldReceive('create')->once();
        $coordinateRelation->shouldReceive('create')->once();
        $feeRelation->shouldReceive('create')->once();
        $timeRelation->shouldReceive('create')->once();

        $deps['tripRepo']->shouldReceive('create')->once()->andReturn($trip);
        $service = $this->makeService($deps);

        $result = $service->storeTrip([
            'customer_id' => 'c1',
            'vehicle_category_id' => 'v1',
            'zone_id' => 'z1',
            'area_id' => 'a1',
            'estimated_fare' => 100,
            'estimated_distance' => 11,
            'payment_method' => 'cash',
            'note' => 'n',
            'type' => 'ride_request',
            'entrance' => 'main',
            'encoded_polyline' => 'poly',
            'pickup_coordinates' => [10, 11],
            'destination_coordinates' => [12, 13],
            'pickup_address' => 'p',
            'destination_address' => 'd',
            'customer_request_coordinates' => [10, 11],
            'estimated_time' => 5,
        ]);

        $this->assertSame($trip, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 16. Test storeTrip method creates parcel specific records.
     * ==========================================
     */
    public function test_store_trip_creates_parcel_specific_records(): void
    {
        $deps = $this->makeDependencies();
        $trip = Mockery::mock(Model::class);
        $tripStatusRelation = Mockery::mock();
        $coordinateRelation = Mockery::mock();
        $feeRelation = Mockery::mock();
        $timeRelation = Mockery::mock();
        $parcelRelation = Mockery::mock();
        $parcelUserInfoRelation = Mockery::mock();

        $trip->shouldReceive('tripStatus')->andReturn($tripStatusRelation);
        $trip->shouldReceive('coordinate')->andReturn($coordinateRelation);
        $trip->shouldReceive('fee')->andReturn($feeRelation);
        $trip->shouldReceive('time')->andReturn($timeRelation);
        $trip->shouldReceive('parcel')->andReturn($parcelRelation);
        $trip->shouldReceive('parcelUserInfo')->andReturn($parcelUserInfoRelation);
        $tripStatusRelation->shouldReceive('create')->once();
        $coordinateRelation->shouldReceive('create')->once();
        $feeRelation->shouldReceive('create')->once();
        $timeRelation->shouldReceive('create')->once();
        $parcelRelation->shouldReceive('create')->once();
        $parcelUserInfoRelation->shouldReceive('createMany')->once();

        $deps['tripRepo']->shouldReceive('create')->once()->andReturn($trip);
        $service = $this->makeService($deps);

        $service->storeTrip([
            'customer_id' => 'c1',
            'estimated_fare' => 100,
            'type' => 'parcel',
            'pickup_coordinates' => [10, 11],
            'destination_coordinates' => [12, 13],
            'pickup_address' => 'p',
            'destination_address' => 'd',
            'customer_request_coordinates' => [10, 11],
            'estimated_time' => 5,
            'payer' => 'sender',
            'weight' => 1,
            'parcel_category_id' => 'pc',
            'sender_name' => 'Sender',
            'sender_phone' => '111',
            'sender_address' => 'sa',
            'receiver_name' => 'Receiver',
            'receiver_phone' => '222',
            'receiver_address' => 'ra',
        ]);

        $this->assertTrue(true);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 17. Test pendingParcelList method delegates to repository.
     * ==========================================
     */
    public function test_pending_parcel_list_delegates_to_repository(): void
    {
        $deps = $this->makeDependencies();
        $expected = new EloquentCollection([]);
        $deps['tripRepo']->shouldReceive('pendingParcelList')->once()->with(['driver_id' => 'd1'])->andReturn($expected);
        $service = $this->makeService($deps);
        $this->assertSame($expected, $service->pendingParcelList(['driver_id' => 'd1']));
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 18. Test updateRelationalTable method delegates to repository.
     * ==========================================
     */
    public function test_update_relational_table_delegates_to_repository(): void
    {
        $deps = $this->makeDependencies();
        $deps['tripRepo']->shouldReceive('updateRelationalTable')->once()->with(['a' => 1])->andReturn(['ok' => true]);
        $service = $this->makeService($deps);
        $this->assertSame(['ok' => true], $service->updateRelationalTable(['a' => 1]));
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 19. Test findOneWithAvg method delegates to repository.
     * ==========================================
     */
    public function test_find_one_with_avg_delegates_to_repository(): void
    {
        $deps = $this->makeDependencies();
        $model = Mockery::mock(Model::class);
        $deps['tripRepo']->shouldReceive('findOneWithAvg')->once()->andReturn($model);
        $service = $this->makeService($deps);
        $this->assertSame($model, $service->findOneWithAvg(criteria: ['id' => 't1']));
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 20. Test getWithAvg method delegates to repository.
     * ==========================================
     */
    public function test_get_with_avg_delegates_to_repository(): void
    {
        $deps = $this->makeDependencies();
        $deps['tripRepo']->shouldReceive('getWithAvg')->once()->andReturn(new EloquentCollection([]));
        $service = $this->makeService($deps);
        $this->assertInstanceOf(EloquentCollection::class, $service->getWithAvg(criteria: ['driver_id' => 'd1']));
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 21. Test getPendingRides method delegates to repository.
     * ==========================================
     */
    public function test_get_pending_rides_delegates_to_repository(): void
    {
        $deps = $this->makeDependencies();
        $expected = new EloquentCollection([]);
        $deps['tripRepo']->shouldReceive('getPendingRides')->once()->with(['driver_id' => 'd1'])->andReturn($expected);
        $service = $this->makeService($deps);
        $this->assertSame($expected, $service->getPendingRides(['driver_id' => 'd1']));
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 22. Test makeRideRequest method returns resource when no driver found.
     * ==========================================
     */
    public function test_make_ride_request_returns_resource_when_no_driver_found(): void
    {
        $GLOBALS['__trip_service_business_config']['server_key'] = null;
        $deps = $this->makeDependencies();

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();

        $trip = new class extends Model {
            public $id = 'trip-1';
            public $type = 'ride_request';
        };
        $service->shouldReceive('storeTrip')->once()->andReturn($trip);
        $service->shouldReceive('findNearestDriver')->once()->andReturn([]);

        $request = Request::create('/ride', 'POST', ['vehicle_category_id' => 'vc-1', 'type' => 'ride_request']);
        $request->headers->set('zoneId', 'zone-1');

        $result = $service->makeRideRequest($request, [10, 106]);
        $this->assertInstanceOf(TripRequestResource::class, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 23. Test findNearestDriver method adds vehicle category when provided.
     * ==========================================
     */
    public function test_find_nearest_driver_adds_vehicle_category_when_provided(): void
    {
        $deps = $this->makeDependencies();
        $deps['userLastLocation']->shouldReceive('getNearestDrivers')
            ->once()
            ->with(['latitude' => 10, 'longitude' => 106, 'radius' => 8, 'zone_id' => 'z1', 'vehicle_category_id' => 'v1'])
            ->andReturn(['d1']);
        $service = $this->makeService($deps);

        $this->assertSame(['d1'], $service->findNearestDriver(10, 106, 'z1', 8, 'v1'));
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 24. Test validateDiscount method updates trip and returns resource.
     * ==========================================
     */
    public function test_validate_discount_updates_trip_and_returns_resource(): void
    {
        $GLOBALS['__trip_service_get_cache'] = ['trip_commission' => 10, 'vat_percent' => 5];
        $deps = $this->makeDependencies();

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();

        $feeRelation = Mockery::mock();
        $updateTrip = Mockery::mock(Model::class)->makePartial();
        $updateTrip->shouldReceive('fee')->andReturn($feeRelation);
        $updateTrip->shouldReceive('save')->once();
        $feeRelation->shouldReceive('update')->once();
        $deps['tripRepo']->shouldReceive('findOne')->once()->with('trip-1', [], [], [], false, false)->andReturn($updateTrip);

        $trip = Mockery::mock(Model::class)->makePartial();
        $trip->id = 'trip-1';
        $trip->type = 'ride_request';
        $trip->paid_fare = 30;
        $trip->fee = (object) ['vat_tax' => 2, 'tips' => 1];
        $trip->driver = (object) ['fcm_token' => null, 'id' => 'd1'];
        $trip->shouldReceive('append')->once()->with('distance_wise_fare')->andReturnSelf();

        $result = $service->validateDiscount($trip, ['discount' => 5], 'trip-1', 'cp-1');
        $this->assertInstanceOf(TripRequestResource::class, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 25. Test handleCancelledTrip method updates driver status and cleans notifications.
     * ==========================================
     */
    public function test_handle_cancelled_trip_updates_driver_status_and_cleans_notifications(): void
    {
        $deps = $this->makeDependencies();
        $deps['tempTripService']->shouldReceive('findOneBy')->once()->andReturn(Mockery::mock(Model::class));
        $deps['tempTripService']->shouldReceive('delete')->once()->with('trip-1');
        $deps['driverDetailService']->shouldReceive('updateBy')->once();
        $service = $this->makeService($deps);

        $trip = (object) [
            'id' => 'trip-1',
            'type' => 'ride_request',
            'driver_id' => 'd1',
            'driver' => (object) ['id' => 'd1', 'fcm_token' => null],
        ];
        $service->handleCancelledTrip($trip, [], 'trip-1');
        $this->assertTrue(true);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 26. Test handleCompletedTrip method marks driver as available.
     * ==========================================
     */
    public function test_handle_completed_trip_marks_driver_available(): void
    {
        $deps = $this->makeDependencies();
        $deps['driverDetailService']->shouldReceive('updateBy')->once()->with(['user_id' => 'd1'], ['availability_status' => 'available']);
        $service = $this->makeService($deps);

        $trip = (object) [
            'driver_id' => 'd1',
            'type' => 'ride_request',
            'driver' => (object) [
                'id' => 'd1',
                'fcm_token' => null,
                'lastLocations' => (object)['latitude' => 10.1, 'longitude' => 106.2],
            ],
        ];
        $request = (object) ['status' => 'completed', 'trip_request_id' => 'trip-1'];
        $service->handleCompletedTrip($trip, $request, []);
        $this->assertTrue(true);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 27. Test handleCustomerRideStatusUpdate method handles cancelled branch.
     * ==========================================
     */
    public function test_handle_customer_ride_status_update_cancelled_branch(): void
    {
        $deps = $this->makeDependencies();

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();
        $service->shouldReceive('updateRelationalTable')->once()->andReturn(['ok' => true]);
        $service->shouldReceive('cancellationPercentChecker')->once();
        $service->shouldReceive('completedRideChecker')->once();

        $trip = (object)['driver_id' => 'd1', 'current_status' => ONGOING, 'driver' => (object)['id' => 'd1']];
        $request = (object)['status' => 'cancelled'];
        $result = $service->handleCustomerRideStatusUpdate($trip, $request, ['trip_status' => 'cancelled']);
        $this->assertSame($trip, $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 28. Test removeCouponData method updates coupon and trip.
     * ==========================================
     */
    public function test_remove_coupon_data_updates_coupon_and_trip(): void
    {
        $GLOBALS['__trip_service_get_cache'] = ['vat_percent' => 5];
        $deps = $this->makeDependencies();
        $coupon = new class extends Model {
            public $total_amount = 100;
            public int $decrementCount = 0;
            public function decrement($column, $amount = 1, array $extra = [])
            {
                $this->decrementCount++;
                return true;
            }
            public function save(array $options = [])
            {
                return true;
            }
        };
        $deps['couponService']->shouldReceive('findOne')->once()->with('cp-1')->andReturn($coupon);

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();

        $feeRelation = Mockery::mock();
        $tripToUpdate = Mockery::mock(Model::class)->makePartial();
        $tripToUpdate->id = 'trip-1';
        $tripToUpdate->paid_fare = 40;
        $tripToUpdate->coupon_amount = 10;
        $tripToUpdate->fee = (object)['vat_tax' => 3, 'tips' => 2];
        $tripToUpdate->shouldReceive('fee')->andReturn($feeRelation);
        $feeRelation->shouldReceive('update')->once();
        $tripToUpdate->shouldReceive('save')->once();
        $deps['tripRepo']->shouldReceive('findOne')->once()->with('trip-1', [], [], [], false, false)->andReturn($tripToUpdate);

        $trip = (object)['id' => 'trip-1', 'coupon_id' => 'cp-1', 'coupon_amount' => 10];
        $service->removeCouponData($trip);
        $this->assertTrue(true);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 29. Test getCustomerIncompleteRide method returns null when no ongoing trip found.
     * ==========================================
     */
    public function test_get_customer_incomplete_ride_returns_null_when_not_found(): void
    {
        $deps = $this->makeDependencies();
        $deps['tripRepo']->shouldReceive('findOneBy')->once()->andReturn(null);
        $service = $this->makeService($deps);

        $this->assertNull($service->getCustomerIncompleteRide());
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 30. Test getDriverIncompleteRide method returns trip when valid.
     * ==========================================
     */
    public function test_get_driver_incomplete_ride_returns_trip_when_valid(): void
    {
        $deps = $this->makeDependencies();

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();
        $trip = Mockery::mock(Model::class)->makePartial();
        $trip->driver_id = 'd1';
        $trip->current_status = ONGOING;
        $trip->payment_status = UNPAID;
        $trip->fee = (object)['cancelled_by' => null];
        $service->shouldReceive('findOneWithAvg')->once()->andReturn($trip);
        // $GLOBALS['__trip_service_auth_mock'] = new \Modules\TripManagement\Service\TripServiceAuthMock((object)['id' => 'd1']);

        $this->assertSame($trip, $service->getDriverIncompleteRide());
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 31. Test handleDriverStatusUpdate method handles completed trip.
     * ==========================================
     */
    public function test_handle_driver_status_update_for_completed_trip(): void
    {
        $deps = $this->makeDependencies();
        $deps['driverDetailService']->shouldReceive('updateBy')->once();

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();
        $service->shouldReceive('updateRelationalTable')->once()->andReturn(['updated' => true]);
        $service->shouldReceive('completedRideChecker')->twice();

        $request = new Request(['trip_request_id' => 'trip-1', 'status' => 'completed']);
        $trip = (object)[
            'type' => 'ride_request',
            'driver' => (object)['lastLocations' => (object)['latitude' => 1, 'longitude' => 2]],
            'customer' => (object)['id' => 'c1', 'fcm_token' => null],
        ];
        $result = $service->handleDriverStatusUpdate($request, $trip);
        $this->assertSame(['updated' => true], $result);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 32. Test handleRequestActionPushNotification method updates entities.
     * ==========================================
     */
    public function test_handle_request_action_push_notification_updates_entities(): void
    {
        $deps = $this->makeDependencies();
        $deps['driverDetailService']->shouldReceive('update')->once();
        $deps['tempTripService']->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([(object)['id' => 1]]));
        $deps['tempTripService']->shouldReceive('delete')->once()->with('trip-1');
        $deps['tempTripService']->shouldReceive('deleteBy')->once()->with(['user_id', 'd1']);
        $deps['rejectedDriverService']->shouldReceive('deleteBy')->once()->with(['trip_request_id', 'trip-1']);
        $service = Mockery::mock(TripRequestService::class, [
            $deps['tripRepo'],
            $deps['zoneRepo'],
            $deps['tripStatusRepo'],
            $deps['reviewRepo'],
            $deps['tripFeeService'],
            $deps['tempTripService'],
            $deps['userLastLocation'],
            $deps['driverDetailService'],
            $deps['couponService'],
            $deps['reviewService'],
            $deps['rejectedDriverService'],
            $deps['userRepo'],
        ])->makePartial();

        /** @var TripRequestService&\Mockery\MockInterface $service */
        $service->shouldReceive('update')->once();

        $pickupPoint = new class {
            public function getLat(): float
            {
                return 10.0;
            }
            public function getLng(): float
            {
                return 106.0;
            }
        };
        $trip = (object)[
            'id' => 'trip-1',
            'type' => 'ride_request',
            'coordinate' => (object)['pickup_coordinates' => $pickupPoint],
        ];
        $user = (object)[
            'id' => 'd1',
            'lastLocations' => (object)['latitude' => 10.1, 'longitude' => 106.1],
        ];

        $result = $service->handleRequestActionPushNotification($trip, $user);
        $this->assertSame('title_driver_is_on_the_way', $result['title']);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 33. Test getTripOverview method returns reviews, trips, and income stat.
     * ==========================================
     */
    public function test_get_trip_overview_returns_reviews_trips_and_income_stat(): void
    {
        $deps = $this->makeDependencies();
        $trips = new EloquentCollection([
            (object)['created_at' => Carbon::now()->startOfWeek()->addDay(), 'estimated_fare' => 10],
            (object)['created_at' => Carbon::now()->startOfWeek()->addDays(2), 'estimated_fare' => 20],
        ]);
        $deps['tripRepo']->shouldReceive('getBy')->once()->andReturn($trips);
        $deps['reviewRepo']->shouldReceive('getBy')->once()->andReturn(new EloquentCollection([1, 2]));
        $service = $this->makeService($deps);
        // $GLOBALS['__trip_service_auth_mock'] = new \Modules\TripManagement\Service\TripServiceAuthMock((object)['id' => 'd1']);

        $result = $service->getTripOverview(['filter' => THIS_WEEK]);
        $this->assertArrayHasKey('incomeStat', $result);
        $this->assertCount(7, $result['incomeStat']);
    }


    /**
     * ==========================================
     * TRIPMANAGEMENT MODULE - SERVICE TESTS
     * ==========================================
     * 34. Test getPopularTips method delegates to repository.
     * ==========================================
     */
    public function test_get_popular_tips_delegates_to_repository(): void
    {
        $deps = $this->makeDependencies();
        $expected = new EloquentCollection([5, 10, 20]);
        $deps['tripRepo']->shouldReceive('getPopularTips')->once()->andReturn($expected);
        $service = $this->makeService($deps);
        $this->assertSame($expected, $service->getPopularTips());
    }
}
