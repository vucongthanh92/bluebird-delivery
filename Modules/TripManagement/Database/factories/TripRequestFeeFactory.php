<?php

namespace Modules\TripManagement\Database\factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\TripManagement\Entities\TripRequest;
use Modules\TripManagement\Entities\TripRequestFee;

class TripRequestFeeFactory extends Factory
{
    protected $model = TripRequestFee::class;

    public function definition(): array
    {
        return [
            'trip_request_id' => TripRequest::factory(),
            'cancellation_fee' => 0,
            'cancelled_by' => null,
            'waiting_fee' => 0,
            'waited_by' => null,
            'idle_fee' => 0,
            'delay_fee' => 0,
            'delayed_by' => null,
            'vat_tax' => 10,
            'tips' => 0,
            'admin_commission' => 0,
        ];
    }
}
