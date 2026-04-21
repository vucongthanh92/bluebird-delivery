<?php

namespace Tests\Unit\Console\Commands;

use App\Console\Commands\CancelPendingTrips;
use Tests\TestCase;
use Database\Seeders\TestCreateCustomerAccountSeeder;
use Database\Seeders\TestVehicleSeeder;
use Database\Seeders\TestCreateDriverAccountSeeder;
use Database\Seeders\TestCreateTripRequestSeeder;

/**
 * Test for CancelPendingTrips Command
 *
 * File test have logic of command trip-request:cancel
 * include cancel pending trips and send notification
 */
class CancelPendingTripsTest extends TestCase
{
    protected $cmd = 'pending-trip-request:cancel';

    /** test CancelPendingTripsTest
     * ==========================================================
     * API test_command_runs_successfully_with_no_pending_trips
     * ==========================================================
     * 1 API test : Command runs successfully with no pending trips
     * ==========================================================
     */
    public function test_command_runs_successfully_without_pending_trips(): void
    {
        $this->artisan($this->cmd)->assertExitCode(0);
    }



    /** test CancelPendingTripsTest
     * ==========================================================
     * test_command_has_trip_status_pending_success
     * ==========================================================
     * 2  Test: test command runs successfully with pending trips
     * ==========================================================
     */
    public function test_command_runs_successfully_with_pending_trips(): void
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverObj::$driverID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => PENDING,
            'created_at' => now()->subMinutes(16),
            'updated_at' => now()->subMinutes(16),
        ]);

        // Step 3: Verify trip request status before running command
        $tripRequest = \Modules\TripManagement\Entities\TripRequest::find($tripRequestSeeder::$tripRequestId);
        $this->assertEquals(PENDING, $tripRequest->current_status);

        // Step 4: Run the scheduled command
        $this->artisan($this->cmd)->assertExitCode(0);

        // Step 5: Verify trip request status after running command
        $tripRequest->refresh();
        $this->assertEquals(CANCELLED, $tripRequest->current_status);
    }



    /** test CancelPendingTripsTest
     * ==========================================================
     * test_command_runs_successfully_with_pending_trips_and_bidding
     * ==========================================================
     * 3  Test: Command runs successfully with pending trips and bidding
     * ==========================================================
     */
    public function test_command_runs_successfully_with_pending_trips_and_bidding(): void
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverObj::$driverID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => PENDING,
            'created_at' => now()->subMinutes(16),
            'updated_at' => now()->subMinutes(16),
        ]);

        $tripRequestSeeder->initTempTripNotifications([
            "driver_id" => $driverObj::$driverID,
        ]);

        // Step 2: Verify command signature and description
        $command = new CancelPendingTrips();
        $this->assertEquals('trip-request:cancel', $command->getName());
        $this->assertEquals('Auto Cancel Pending Trip after certain period', $command->getDescription());

        // Step 3: Verify trip request status before running command
        $tripRequest = \Modules\TripManagement\Entities\TripRequest::find($tripRequestSeeder::$tripRequestId);
        $this->assertEquals('pending', $tripRequest->current_status);

        // Step 4: Run the scheduled command
        $this->artisan('pending-trip-request:cancel')
            ->assertExitCode(0);

        // Step 5: Verify trip request status after running command
        $tripRequest->refresh();
        $this->assertEquals(PENDING, $tripRequest->current_status);
    }



    /** test CancelPendingTripsTest
     * ==========================================================
     * test_command_runs_successfully_with_accepted_trips
     * ==========================================================
     * 2  Test: test command runs successfully with accepted trips
     * ==========================================================
     */
    public function test_command_runs_successfully_with_accepted_trips(): void
    {
        // Step 1: Arrange - Prepare the environment
        // init data for customer
        $customerSeeder = new TestCreateCustomerAccountSeeder();
        $customerSeeder->createCustomer();

        // init data for driver
        $driverObj = new TestCreateDriverAccountSeeder();
        $driverObj->initDriverData([
            'testcase_key' => '',
        ]);

        // init data for vehicle
        $vehicleObj = new TestVehicleSeeder();
        $vehicleObj->createVehicle([
            'driver_id' => $driverObj::$driverID,
        ]);

        $tripRequestSeeder = new TestCreateTripRequestSeeder();
        $tripRequestSeeder->initTripRequest([
            'vehicle_category_id' => $vehicleObj::$vehicleCategoryID,
            'zone_id' => $this->variables->zoneID,
            'customer_id' => $customerSeeder::$customerID,
            'driver_id' => $driverObj::$driverID,
            'actual_fare' => 50.5,
            'estimated_fare' => 50.5,
            'paid_fare' => 50.5,
            'estimated_distance' => 3.77,
            'current_status' => ACCEPTED,
            'created_at' => now()->subMinutes(16),
            'updated_at' => now()->subMinutes(16),
        ]);

        // Step 3: Verify trip request status before running command
        $tripRequest = \Modules\TripManagement\Entities\TripRequest::find($tripRequestSeeder::$tripRequestId);
        $this->assertEquals(ACCEPTED, $tripRequest->current_status);

        // Step 4: Run the scheduled command
        $this->artisan($this->cmd)->assertExitCode(0);

        // Step 5: Verify trip request status after running command
        $tripRequest->refresh();
        $this->assertEquals(ACCEPTED, $tripRequest->current_status);
    }
}
