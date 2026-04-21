<?php

namespace Tests\Unit\ReviewModule\Service;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Modules\ReviewModule\Entities\Review;
use Mockery;
use Modules\ReviewModule\Repository\ReviewRepositoryInterface;
use Modules\ReviewModule\Service\ReviewService;
use Tests\Unit\UnitTestCase;

class ReviewServiceTest extends UnitTestCase
{
    public function test_index_transforms_status_and_search_criteria(): void
    {
        $repo = Mockery::mock(ReviewRepositoryInterface::class);
        $repo->shouldReceive('getBy')->once()->withArgs(function (...$args) {
            $criteria = $args[0] ?? [];
            $searchCriteria = $args[1] ?? [];
            return ($criteria['is_active'] ?? null) === 1
                && ($searchCriteria['value'] ?? null) === 'john';
        })->andReturn(new EloquentCollection([]));

        $service = new ReviewService($repo);
        $result = $service->index(['status' => 'active', 'search' => 'john']);

        $this->assertInstanceOf(EloquentCollection::class, $result);
    }

    public function test_export_maps_driver_review_shape(): void
    {
        $repo = Mockery::mock(ReviewRepositoryInterface::class);
        $review = new Review();
        $review->id = 11;
        $review->rating = 5;
        $review->feedback = 'Great';
        $review->setRelation('trip', (object) ['ref_id' => 'TRP-001']);
        $review->setRelation('givenUser', (object) ['first_name' => 'John', 'last_name' => 'Doe']);
        $repo->shouldReceive('getBy')->andReturn(new EloquentCollection([$review]));

        $service = new ReviewService($repo);
        $result = $service->export('d1', 'customer', null, 'driver');

        $this->assertSame(11, $result->first()['Id']);
        $this->assertSame('TRP-001', $result->first()['Trip Id']);
        $this->assertSame('John Doe', $result->first()['Reviewer']);
    }

    public function test_api_review_store_merges_fields_and_calls_repository(): void
    {
        $repo = Mockery::mock(ReviewRepositoryInterface::class);
        $repo->shouldReceive('create')->once()->withArgs(function ($payload) {
            return ($payload['given_by'] ?? null) === 'u1'
                && ($payload['received_by'] ?? null) === 'c1'
                && ($payload['trip_type'] ?? null) === 'ride_request'
                && ($payload['trip_request_id'] ?? null) === 't1'
                && ($payload['rating'] ?? null) === 5;
        });

        $service = new ReviewService($repo);
        $user = (object) ['id' => 'u1', 'user_type' => 'driver'];
        $trip = (object) ['id' => 't1', 'type' => 'ride_request', 'customer_id' => 'c1', 'driver_id' => 'd1'];
        $service->apiReviewStore($user, $trip, ['rating' => 5, 'feedback' => 'ok']);

        $this->assertTrue(true);
    }

    public function test_get_with_avg_delegates_to_repository(): void
    {
        $repo = Mockery::mock(ReviewRepositoryInterface::class);
        $repo->shouldReceive('getWithAvg')->once()->andReturn(new EloquentCollection([]));

        $service = new ReviewService($repo);
        $result = $service->getWithAvg(criteria: ['received_by' => 'u1']);

        $this->assertInstanceOf(EloquentCollection::class, $result);
    }
}
