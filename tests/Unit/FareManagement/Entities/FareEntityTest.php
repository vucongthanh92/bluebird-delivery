<?php

namespace Tests\Unit\FareManagement;

use Tests\TestCase;
use Modules\FareManagement\Entities\TripFare;
use Modules\FareManagement\Entities\ParcelFare;
use Modules\FareManagement\Entities\ParcelFareWeight;
use Modules\FareManagement\Entities\ZoneWiseDefaultTripFare;

class FareEntityTest extends TestCase
{
    public function test_trip_fare_relations()
    {
        $model = new TripFare();
        $this->assertNotNull($model->zone());
        $this->assertNotNull($model->vehicleCategory());
        $this->assertNotNull($model->defaultFare());
    }

    public function test_parcel_fare_relations()
    {
        $model = new ParcelFare();
        $this->assertNotNull($model->fares());
        $this->assertNotNull($model->zone());
    }

    public function test_parcel_fare_weight_relations()
    {
        $model = new ParcelFareWeight();
        $this->assertNotNull($model->parcelFare());
        $this->assertNotNull($model->parcelWeight());
        $this->assertNotNull($model->parcelCategory());
        $this->assertNotNull($model->zone());
    }

    public function test_zone_default_fare_relations()
    {
        $model = new ZoneWiseDefaultTripFare();
        $this->assertNotNull($model->zone());
        $this->assertNotNull($model->tripFares());
    }
}
