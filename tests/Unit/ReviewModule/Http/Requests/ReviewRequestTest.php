<?php

namespace Tests\Unit\ReviewModule\Http\Requests;

use Modules\ReviewModule\Http\Requests\ReviewRequest;
use PHPUnit\Framework\TestCase;

class ReviewRequestTest extends TestCase
{
    public function test_rules_and_authorize(): void
    {
        $request = new ReviewRequest();

        $this->assertTrue($request->authorize());
        $this->assertSame([
            'ride_request_id' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
            'feedback' => 'sometimes',
        ], $request->rules());
    }
}

