<?php

namespace Tests\Unit\AdminModule;

use Tests\TestCase;
use Modules\AdminModule\Service\AdminNotificationService;
use Modules\AdminModule\Repository\AdminNotificationRepositoryInterface;
use Modules\AdminModule\Entities\AdminNotification;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Mockery;

class AdminNotificationServiceTest extends TestCase
{
    // Test updating with ID 0
    public function test_service_update_with_zero_id_updates_all()
    {
        // Create a mock notification to be returned
        $notification = new AdminNotification();
        $notification->id = 1;

        // Mock the repository
        $repo = Mockery::mock(AdminNotificationRepositoryInterface::class);

        // Mock the updatedBy method
        $repo->shouldReceive('updatedBy')->once();

        // Mock the getBy method to return a collection with our mock notification
        $repo->shouldReceive('getBy')
            ->once()
            ->withArgs(function (
                array $criteria = [],
                array $searchCriteria = [],
                array $whereInCriteria = [],
                array $whereBetweenCriteria = [],
                array $whereHasRelations = [],
                array $withAvgRelations = [],
                array $relations = [],
                array $orderBy = [],
                ?int $limit = null,
                ?int $offset = null,
                bool $onlyTrashed = false,
                bool $withTrashed = false,
                array $withCountQuery = [],
                array $appends = []
            ) {
                return true;
            })->andReturn(new EloquentCollection([$notification]));

        // Mock the first() method on the collection returned by getBy
        $service = new AdminNotificationService($repo);
        $result = $service->update(0, ['is_seen' => true]);

        // Assert that the returned notification is the first one
        $this->assertInstanceOf(AdminNotification::class, $result);
        $this->assertSame(1, $result->id);
    }


    // Test updating with a specific ID
    public function test_service_update_with_specific_id()
    {
        // Create a mock notification to be returned
        $notification = new AdminNotification();
        $notification->id = 1;

        // Mock the repository
        $repo = Mockery::mock(AdminNotificationRepositoryInterface::class);
        $repo->shouldReceive('update')
            ->once()
            ->withArgs(function (
                string|int $id,
                array $data = []
            ) {
                return true;
            })->andReturn($notification);

        // Call the service method
        $service = new AdminNotificationService($repo);
        $result = $service->update(10, ['is_seen' => true]);

        // Assert that the returned notification is the one we mocked
        $this->assertEquals(1, $result->id);
    }
}
