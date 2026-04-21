<?php

namespace Tests\Unit\FareManagement;

use Tests\TestCase;
use Modules\FareManagement\Repository\Eloquent\TripFareRepository;
use Modules\FareManagement\Repository\Eloquent\ParcelFareRepository;
use Modules\FareManagement\Repository\Eloquent\ParcelFareWeightRepository;
use Modules\FareManagement\Repository\Eloquent\ZoneWiseDefaultTripFareRepository;
use Modules\FareManagement\Entities\TripFare;
use Modules\FareManagement\Entities\ParcelFare;
use Modules\FareManagement\Entities\ParcelFareWeight;
use Modules\FareManagement\Entities\ZoneWiseDefaultTripFare;

class FareRepositoryTest extends TestCase
{
    public function test_trip_fare_repo_constructs()
    {
        $repo = new TripFareRepository(new TripFare());
        $this->assertInstanceOf(TripFareRepository::class, $repo);
    }

    public function test_parcel_fare_repo_constructs()
    {
        $repo = new ParcelFareRepository(new ParcelFare());
        $this->assertInstanceOf(ParcelFareRepository::class, $repo);
    }

    public function test_parcel_fare_weight_repo_constructs()
    {
        $repo = new ParcelFareWeightRepository(new ParcelFareWeight());
        $this->assertInstanceOf(ParcelFareWeightRepository::class, $repo);
    }

    public function test_zone_default_fare_repo_constructs()
    {
        $repo = new ZoneWiseDefaultTripFareRepository(new ZoneWiseDefaultTripFare());
        $this->assertInstanceOf(ZoneWiseDefaultTripFareRepository::class, $repo);
    }
}
