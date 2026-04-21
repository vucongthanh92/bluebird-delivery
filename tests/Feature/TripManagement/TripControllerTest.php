<?php

namespace Tests\Feature\TripManagement;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Modules\TripManagement\Entities\TripRequest;
use Modules\TripManagement\Entities\TripRequestFee;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Entities\DriverDetail;
use Illuminate\Support\Facades\Auth;

class TripControllerTest extends TestCase
{
    use RefreshDatabase;

    private $admin;
    private $driver;
    private $customer;
    private $trip;

    public function setUp(): void
    {
        parent::setUp();

        // Create test users with correct user type
        $this->admin = User::factory()->create([
            'user_type' => 'super-admin',
            'is_active' => 1,
            'email' => 'admin@test.com'
        ]);

        $this->driver = User::factory()->create([
            'user_type' => 'driver',
            'is_active' => 1
        ]);

        $this->customer = User::factory()->create([
            'user_type' => 'customer',
            'is_active' => 1
        ]);

        // Create driver details
        DriverDetail::create([
            'user_id' => $this->driver->id,
            'availability_status' => 'on_trip'
        ]);

        // Create a test trip with all required fields
        $this->trip = TripRequest::create([
            'customer_id' => $this->customer->id,
            'driver_id' => $this->driver->id,
            'payment_status' => 'unpaid',
            'current_status' => 'completed',
            'paid_fare' => 100.00,
            'estimated_fare' => 95.00,
            'actual_fare' => 100.00,
            'estimated_distance' => 5.0,
            'actual_distance' => 5.2,
            'type' => 'ride',
            'rise_request_count' => 0,
            'is_paused' => false
        ]);

        // Create trip fee
        TripRequestFee::create([
            'trip_request_id' => $this->trip->id,
            'admin_commission' => 10.00,
            'vat_tax' => 5.00,
            'cancellation_fee' => 0.00,
            'waiting_fee' => 0.00,
            'idle_fee' => 0.00,
            'delay_fee' => 0.00,
            'tips' => 0.00
        ]);
    }

    public function test_update_payment_status()
    {
        // Act as admin
        $this->actingAs($this->admin);

        // Test successful payment status update
        $response = $this->postJson($this->appConfig->restUrl . '/admin/trip/update/payment-status', [
            'trip_id' => $this->trip->id,
            'payment_status' => 'paid'
        ]);

        // Assert response
        $response->assertJson([
            'status' => 'success',
            'message' => 'Payment status updated successfully'
        ]);

        // Assert database was updated
        $this->assertDatabaseHas('trip_requests', [
            'id' => $this->trip->id,
            'payment_status' => 'paid'
        ]);

        // Assert driver status was updated to available since this was their only unpaid trip
        $this->assertDatabaseHas('driver_details', [
            'user_id' => $this->driver->id,
            'availability_status' => 'available'
        ]);
    }

    public function test_update_payment_status_validation_error()
    {
        $this->actingAs($this->admin);

        // Test with invalid payment status
        $response = $this->postJson($this->appConfig->restUrl . '/admin/trip/update/payment-status', [
            'trip_id' => $this->trip->id,
            'payment_status' => 'invalid_status'
        ]);

        $response->assertJson([
            'status' => 'error',
            'message' => 'The selected payment status is invalid.'
        ]);

        // Assert database was not updated
        $this->assertDatabaseHas('trip_requests', [
            'id' => $this->trip->id,
            'payment_status' => 'unpaid'
        ]);
    }

    public function test_update_payment_status_invalid_trip()
    {
        $this->actingAs($this->admin);

        // Test with non-existent trip ID
        $response = $this->postJson($this->appConfig->restUrl . '/admin/trip/update/payment-status', [
            'trip_id' => 'non-existent-id',
            'payment_status' => 'paid'
        ]);

        $response->assertJson([
            'status' => 'error',
            'message' => 'Trip not found'
        ]);
    }

    public function test_driver_status_remains_on_trip_with_other_unpaid_trips()
    {
        $this->actingAs($this->admin);

        // Create another unpaid trip for the same driver
        $anotherTrip = TripRequest::create([
            'customer_id' => $this->customer->id,
            'driver_id' => $this->driver->id,
            'payment_status' => 'unpaid',
            'current_status' => 'completed',
            'paid_fare' => 150.00,
            'estimated_fare' => 145.00,
            'actual_fare' => 150.00,
            'estimated_distance' => 7.0,
            'actual_distance' => 7.3,
            'type' => 'ride',
            'rise_request_count' => 0,
            'is_paused' => false
        ]);

        TripRequestFee::create([
            'trip_request_id' => $anotherTrip->id,
            'admin_commission' => 15.00,
            'vat_tax' => 7.50,
            'cancellation_fee' => 0.00,
            'waiting_fee' => 0.00,
            'idle_fee' => 0.00,
            'delay_fee' => 0.00,
            'tips' => 0.00
        ]);

        // Update payment status of first trip
        $response = $this->postJson($this->appConfig->restUrl . '/admin/trip/update/payment-status', [
            'trip_id' => $this->trip->id,
            'payment_status' => 'paid'
        ]);

        $response->assertJson([
            'status' => 'success',
            'message' => 'Payment status updated successfully'
        ]);

        // Assert driver status remains as on_trip since there's still an unpaid trip
        $this->assertDatabaseHas('driver_details', [
            'user_id' => $this->driver->id,
            'availability_status' => 'on_trip'
        ]);
    }
}
