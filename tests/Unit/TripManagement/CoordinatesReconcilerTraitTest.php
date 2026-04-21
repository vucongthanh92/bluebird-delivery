<?php

namespace Tests\Unit\TripManagement;

use Tests\TestCase;
use Modules\TripManagement\Lib\CoordinatesReconcilerTrait;
use Tests\Helpers\CoordinatesReconcilerTraitMockup;
use Mockery;

class CoordinatesReconcilerTraitTest extends TestCase
{
    use CoordinatesReconcilerTrait, CoordinatesReconcilerTraitMockup {
        CoordinatesReconcilerTraitMockup::getDetailLocationName insteadof CoordinatesReconcilerTrait;
        CoordinatesReconcilerTrait::getDetailLocationName as originalGetDetailLocationName;
    }

    public function setUp(): void
    {
        parent::setUp();
        $this->setupCoordinatesReconcilerMocks();

        $this->beforeApplicationDestroyed(function () {
            Mockery::close();
        });
    }

    public function testReconcileWithMatchingCoordinates()
    {
        $testData = $this->getTestCoordinatesData();
        $polylineData = $this->getTestPolylineData();

        $pickupCoordinates = $testData['kai_tak_pickup']['coordinates'];
        $destinationCoordinates = $testData['airport_destination']['coordinates'];
        $encodedPolyline = $polylineData['kai_tak_to_airport'];

        $result = $this->reconcile($pickupCoordinates, $destinationCoordinates, $encodedPolyline);

        $this->assertNull($result);
    }

    public function testReconcileWithDifferingPickupCoordinates()
    {
        $testData = $this->getTestCoordinatesData();
        $polylineData = $this->getTestPolylineData();

        $pickupCoordinates = $testData['central_hk']['coordinates'];
        $destinationCoordinates = $testData['airport_destination']['coordinates'];
        $encodedPolyline = $polylineData['kai_tak_to_airport'];

        $result = $this->reconcile($pickupCoordinates, $destinationCoordinates, $encodedPolyline);

        $this->assertNotNull($result);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('pickup_coordinates', $result);
        $this->assertArrayHasKey('destination_coordinates', $result);
    }

    /**
     * Test reconcile method when destination coordinates differ from polyline.
     *
     * @return void
     */
    public function testReconcileWithDifferingDestinationCoordinates()
    {
        $pickupCoordinates = '[22.32420605662246,114.19923707842827]';
        $destinationCoordinates = '[22.313473628878693,113.91372833400966]';
        $encodedPolyline = '_eggCgp_xTLqJ?o@PaAIk@K[cBoCoAeCQs@A}A]yGSeF]yIOuDU{A]gH[i@]a@aCgAm@[uBgAqA]s@By@f@uDtFqEdFyFtH_DnDq@P}@?e@QmC{As@KgB^yEfB}Az@aAlAoFtKkRf`@aB|DShAM|A@`F@tLFvQKvAu@jCiAjDQnAIrFCfEYtDe@rCk@pBcBpEuA|B]`ACx@NxGCbDg@fE_BpGAz@J|@v@rDp@nBX^tA~@`Bx@l@d@j@x@V~@AvBi@zAyAbDMdAD|@Rv@zCpDnEpEh@fANdAMpBaChGW~ACdEJ`Dj@tC\\bAz@hCXpB@lBUfB_@fAq@hAaA|@oBjBm@jA]lBEhBHpCN|GIbELz@|DdMfC`IrA|DnBbKj@rDH~EI|AW~@k@t@qA|@s@n@_@v@MxALn@|BdDdAnAf@pAFv@_@zBm@dBuAvBeApB_@hA]pBBnAf@nBn@x@fAh@tEh@lBVrD?hBPhBVdCr@vAt@dApA\\hAXbCI`AUv@_AvAsAz@uA^kFhAuK|Co@BcDlAkBv@aAz@kCpBmCdEQ`@uBjGuAtCgB~BaCpBmCvAgA`@}Dj@oDHoFDg@FwCn@qC|AoApAuAjCk@lBg@bFN|Fd@bCdArCbBdDbBfCdAxBx@pBdArDrArFhCvIxDxJfH|PhA`DtAdFv@nEd@|D`@dHL`LRxT?pPQdD{@dEkArDyApDyA~BiAnAgBnA{Av@aA^}Ct@oJzAoDv@oEtAiAr@gAvAu@bBMl@Kf@IbBHtBV`Bp@jDnA|GtC`PvFb[jOny@xBzKvBxHhA|CbAjBx@~AtDtGnMdUtA`CpBxDjBdEVzA\\`DT`EXbIp@pFt@vC`GbOzDbJlAvCfA~DtBfOvAdF~A`EpAbCbCjDnB~BrEvEbKrK`NvNzEjFzDhF|@~A~@tBfBnFnAhGV`C\\nGAbFS~FMjFLtJx@bInAhGtDjL|HbU|CnIrDjJ~C`FlB~B|BtB`H`EpGnDxDrC`DzCdDzDxArB`AzAf@~@zLvVtPp\\dQj\\zEtJbKvVdEhMr@rCfA`GxBnOnBhNzAdL`CzOvBzIjAdDpDlHtAxBlGxHvEfElEzE|AbCdBbEjAhE\\tBP|ANpBNnGO`EKxAu@~EmA|Eo@|AAb@AHmCnGeC|DFlAhFbGd@\\RA`@RD^O\\[HkC`RcAvHLr@JHL\\En@QrA_@l@YpAOdBAhBuAbHcAdFq@|Bu@~AO|@DHBTGTMPSl@A|@eArGm@jCe@nAU`ADN?^{C`OwD?iBb@oHzBkGfCcDdA';

        $result = $this->reconcile($pickupCoordinates, $destinationCoordinates, $encodedPolyline);

        $this->assertNotNull($result);
        $this->assertNull($result['pickup_coordinates']);
        $this->assertArrayHasKey('destination_coordinates', $result);
        $this->assertEquals([22.29993, 113.91715], $result['destination_coordinates']['point']);
        $this->assertEquals('23 S Runway Rd, Chek Lap Kok, Hong Kong', $result['destination_coordinates']['name']);
    }


    public function testReconcileWithDifferingBothCoordinates()
    {
        $pickupCoordinates = '[22.29993,113.91715]';
        $destinationCoordinates = '[22.313473628878693,113.91372833400966]';
        $encodedPolyline = '_eggCgp_xTLqJ?o@PaAIk@K[cBoCoAeCQs@A}A]yGSeF]yIOuDU{A]gH[i@]a@aCgAm@[uBgAqA]s@By@f@uDtFqEdFyFtH_DnDq@P}@?e@QmC{As@KgB^yEfB}Az@aAlAoFtKkRf`@aB|DShAM|A@`F@tLFvQKvAu@jCiAjDQnAIrFCfEYtDe@rCk@pBcBpEuA|B]`ACx@NxGCbDg@fE_BpGAz@J|@v@rDp@nBX^tA~@`Bx@l@d@j@x@V~@AvBi@zAyAbDMdAD|@Rv@zCpDnEpEh@fANdAMpBaChGW~ACdEJ`Dj@tC\\bAz@hCXpB@lBUfB_@fAq@hAaA|@oBjBm@jA]lBEhBHpCN|GIbELz@|DdMfC`IrA|DnBbKj@rDH~EI|AW~@k@t@qA|@s@n@_@v@MxALn@|BdDdAnAf@pAFv@_@zBm@dBuAvBeApB_@hA]pBBnAf@nBn@x@fAh@tEh@lBVrD?hBPhBVdCr@vAt@dApA\\hAXbCI`AUv@_AvAsAz@uA^kFhAuK|Co@BcDlAkBv@aAz@kCpBmCdEQ`@uBjGuAtCgB~BaCpBmCvAgA`@}Dj@oDHoFDg@FwCn@qC|AoApAuAjCk@lBg@bFN|Fd@bCdArCbBdDbBfCdAxBx@pBdArDrArFhCvIxDxJfH|PhA`DtAdFv@nEd@|D`@dHL`LRxT?pPQdD{@dEkArDyApDyA~BiAnAgBnA{Av@aA^}Ct@oJzAoDv@oEtAiAr@gAvAu@bBMl@Kf@IbBHtBV`Bp@jDnA|GtC`PvFb[jOny@xBzKvBxHhA|CbAjBx@~AtDtGnMdUtA`CpBxDjBdEVzA\\`DT`EXbIp@pFt@vC`GbOzDbJlAvCfA~DtBfOvAdF~A`EpAbCbCjDnB~BrEvEbKrK`NvNzEjFzDhF|@~A~@tBfBnFnAhGV`C\\nGAbFS~FMjFLtJx@bInAhGtDjL|HbU|CnIrDjJ~C`FlB~B|BtB`H`EpGnDxDrC`DzCdDzDxArB`AzAf@~@zLvVtPp\\dQj\\zEtJbKvVdEhMr@rCfA`GxBnOnBhNzAdL`CzOvBzIjAdDpDlHtAxBlGxHvEfElEzE|AbCdBbEjAhE\\tBP|ANpBNnGO`EKxAu@~EmA|Eo@|AAb@AHmCnGeC|DFlAhFbGd@\\RA`@RD^O\\[HkC`RcAvHLr@JHL\\En@QrA_@l@YpAOdBAhBuAbHcAdFq@|Bu@~AO|@DHBTGTMPSl@A|@eArGm@jCe@nAU`ADN?^{C`OwD?iBb@oHzBkGfCcDdA';

        $result = $this->reconcile($pickupCoordinates, $destinationCoordinates, $encodedPolyline);

        $this->assertNotNull($result);
        $this->assertArrayHasKey('pickup_coordinates', $result);
        $this->assertArrayHasKey('destination_coordinates', $result);
        $this->assertEquals([22.324206056622, 114.19923707843], $result['pickup_coordinates']['point']);
        $this->assertEquals('85FX+MM Kai Tak, Hong Kong', $result['pickup_coordinates']['name']);
        $this->assertEquals([22.29993, 113.91715], $result['destination_coordinates']['point']);
        $this->assertEquals('23 S Runway Rd, Chek Lap Kok, Hong Kong', $result['destination_coordinates']['name']);
    }
}
