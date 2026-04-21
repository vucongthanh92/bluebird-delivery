<?php
namespace Tests\Helpers;
use Modules\ZoneManagement\Entities\Zone;
use Modules\UserManagement\Entities\User;
use Illuminate\Support\Str;
trait ZoneTestHelper
{
    /**
     * Create an admin user with specific permission
     */
    protected function createAdminWithPermission(string $permission): User
    {
        $admin = User::factory()->create([
            'user_type' => 'admin',
            'is_active' => true,
        ]);

        // Grant permission (adjust based on your permission system)
        // $admin->givePermissionTo($permission);

        return $admin;
    }

    /**
     * Create admin without specific permission
     */
    protected function createAdminWithoutPermission(): User
    {
        return User::factory()->create([
            'user_type' => 'admin',
            'is_active' => true,
        ]);
    }

    /**
     * Create super admin user
     */
    protected function createSuperAdmin(): User
    {
        $admin = User::factory()->create([
            'user_type' => 'admin',
            'is_active' => true,
        ]);

        $admin->givePermissionTo('super-admin');

        return $admin;
    }

    /**
     * Get valid zone creation data
     */
    protected function getValidZoneData(array $overrides = []): array
    {
        return array_merge([
            '_token' => 'FlG4Knqrxef8nS0LGSTHT2Q369I9F7QK30V1DbQk',
            'name' => 'Test Zone ' . Str::random(5),
            'coordinates' => $this->getValidPolygonCoordinates(),
            'is_active' => true,
        ], $overrides);
    }

    /**
     * Get valid polygon coordinates in GeoJSON format
     */
    protected function getValidPolygonCoordinates()
    {
        return '(10.852535571902086, 106.65103094970573),(10.852872754146723, 106.61978857910026),(10.836350377003749, 106.58957617675651),(10.816117652743408, 106.60056250488151),(10.819489868318161, 106.68948309814323),(10.84950091458334, 106.65686743652213)';
    }

    /**
     * Create a zone with default or custom attributes
     */
    protected function createZone(array $attributes = []): Zone
    {
        return Zone::factory()->create(array_merge([
            'name' => 'Test Zone ' . Str::random(5),
            'is_active' => true,
        ], $attributes));
    }

    /**
     * Create multiple zones
     */
    protected function createMultipleZones(int $count = 5): \Illuminate\Database\Eloquent\Collection
    {
        return Zone::factory()->count($count)->create();
    }

    /**
     * Create soft-deleted zone
     */
    protected function createSoftDeletedZone(array $attributes = []): Zone
    {
        $zone = $this->createZone($attributes);
        $zone->delete();

        return $zone;
    }
}
