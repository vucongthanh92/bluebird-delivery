<?php

namespace Tests\Unit\ReviewModule\Entities;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\ReviewModule\Entities\Review;
use Tests\Unit\UnitTestCase;

class ReviewEntityTest extends UnitTestCase
{
    public function test_fillable_and_casts(): void
    {
        $model = new Review();

        $this->assertSame([
            'trip_request_id',
            'given_by',
            'received_by',
            'trip_type',
            'rating',
            'feedback',
            'images',
            'is_saved',
            'deleted_at',
            'created_at',
            'updated_at',
        ], $model->getFillable());

        $model->rating = '5';
        $model->images = ['a.png'];
        $model->is_saved = 1;
        $this->assertIsInt($model->rating);
        $this->assertIsArray($model->images);
        $this->assertIsBool($model->is_saved);
    }

    public function test_relations(): void
    {
        $model = new Review();
        $this->assertInstanceOf(BelongsTo::class, $model->customer());
        $this->assertInstanceOf(BelongsTo::class, $model->givenUser());
        $this->assertInstanceOf(BelongsTo::class, $model->recievedUser());
        $this->assertInstanceOf(BelongsTo::class, $model->trip());
    }
}

