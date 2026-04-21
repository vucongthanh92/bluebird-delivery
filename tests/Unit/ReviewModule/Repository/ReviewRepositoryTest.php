<?php

namespace Tests\Unit\ReviewModule\Repository;

use Modules\ReviewModule\Entities\Review;
use Modules\ReviewModule\Repository\Eloquent\ReviewRepository;
use Tests\Unit\UnitTestCase;

class ReviewRepositoryTest extends UnitTestCase
{
    public function test_review_repository_constructs(): void
    {
        $repo = new ReviewRepository(new Review());
        $this->assertInstanceOf(ReviewRepository::class, $repo);
    }
}

