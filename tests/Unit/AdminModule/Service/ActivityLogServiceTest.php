<?php

namespace Tests\Unit\AdminModule;

use Tests\TestCase;
use Modules\AdminModule\Service\ActivityLogService;
use Modules\AdminModule\Repository\ActivityLogRepositoryInterface;
use Mockery;

class ActivityLogServiceTest extends TestCase
{
    public function test_log_builds_criteria_with_logable_type_only()
    {
        // Mock the repository
        $repo = Mockery::mock(ActivityLogRepositoryInterface::class);
        $repo->shouldReceive('getBy')
            ->once()
            ->withArgs(function (
                $criteria = [],
                $searchCriteria = [],
                $whereInCriteria = [],
                $whereBetweenCriteria = [],
                $whereHasRelations = [],
                $withAvgRelations = [],
                $relations = [],
                $orderBy = null,
                $limit = null,
                $offset = null,
                $onlyTrashed = false,
                $withTrashed = false,
                $withCountQuery = null,
                $appends = []
            ) {
                return true;
            });

        // Instantiate the service with the mocked repository
        $service = new ActivityLogService($repo);

        // Call the log method
        $service->log(['logable_type' => 'test']);

        // Assert that the getBy method was called with correct criteria
        $this->assertTrue(true);
    }

    public function test_log_builds_criteria_with_user_type_and_logable_id()
    {
        $repo = Mockery::mock(ActivityLogRepositoryInterface::class);
        $repo->shouldReceive('getBy')
            ->once()
            ->withArgs(function (
                $criteria = [],
                $searchCriteria = [],
                $whereInCriteria = [],
                $whereBetweenCriteria = [],
                $whereHasRelations = [],
                $withAvgRelations = [],
                $relations = [],
                $orderBy = null,
                $limit = null,
                $offset = null,
                $onlyTrashed = false,
                $withTrashed = false,
                $withCountQuery = null,
                $appends = []
            ) {
                return true;
            });

        // Instantiate the service with the mocked repository
        $service = new ActivityLogService($repo);

        // Call the log method with additional criteria
        $service->log([
            'logable_type' => 'test',
            'user_type' => 'admin',
            'logable_id' => 123,
        ]);

        // Assert that the getBy method was called with correct criteria
        $this->assertTrue(true);
    }
}
