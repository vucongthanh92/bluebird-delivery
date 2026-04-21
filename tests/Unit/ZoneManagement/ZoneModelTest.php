<?php

namespace Tests\Unit\ZoneManagement;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\ZoneManagement\Entities\Zone;
use Modules\FareManagement\Entities\TripFare;
use Modules\FareManagement\Entities\ZoneWiseDefaultTripFare;
use Modules\TripManagement\Entities\TripRequest;
use Modules\UserManagement\Entities\UserLastLocation;
use Modules\AdminModule\Entities\ActivityLog;
use MatanYadaev\EloquentSpatial\Objects\Polygon;
use Database\Factories\UserFactory;

class ZoneModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test zone has fillable attributes
     *
     * @return void
     */
    public function test_zone_has_fillable_attributes()
    {
        // Arrange & Act
        $zone = new Zone();
        $fillable = $zone->getFillable();

        // Assert
        $this->assertContains('name', $fillable);
        $this->assertContains('coordinates', $fillable);
        $this->assertContains('is_active', $fillable);
    }

    /**
     * Test zone casts is_active to boolean
     *
     * @return void
     */
    public function test_zone_casts_is_active_to_boolean()
    {
        // Arrange
        $zone = Zone::factory()->create([
            'name' => 'Test Zone',
            'is_active' => 1
        ]);

        // Act & Assert
        $this->assertIsBool($zone->is_active);
        $this->assertTrue($zone->is_active);
    }


    /**
     * Test zone casts coordinates to Polygon
     *
     * @return void
     */
    public function test_zone_casts_coordinates_to_polygon()
    {
        $zone = Zone::factory()->create([
            'name' => 'Test Zone',
            'is_active' => 1
        ]);

        // Act & Assert
        $this->assertInstanceOf(Polygon::class, $zone->coordinates);
    }

    /**
     * Test zone has soft deletes trait
     *
     * @return void
     */
    public function test_zone_has_soft_deletes_trait()
    {
        // Arrange: Create admin and active zone
        $adminLoginReq = (new UserFactory())->getAdminUserLogin()->make();
        $this->baseFlowAdminLogin($adminLoginReq);

        // Arrange
        $zone = Zone::factory()->create([
            'name' => 'Test Zone',
            'is_active' => 1
        ]);

        // Act
        $zone->delete();

        // Assert
        $this->assertSoftDeleted('zones', ['id' => $zone->id]);
        $this->assertNotNull($zone->deleted_at);
    }

    /**
     * Test zone has UUID trait
     *
     * @return void
     */
    public function test_zone_has_uuid_trait()
    {
        // Arrange & Act
        $zone = Zone::factory()->create([
            'name' => 'Test Zone',
            'is_active' => 1
        ]);

        // Assert
        $this->assertEquals(36, strlen($zone->id));
    }
}
