<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\ReviewModule\Entities\Review;
use Illuminate\Support\Str;

class TestCreateReviewSeeder extends Seeder
{
    public static $reviewID;

    public function run(): void {}

    public function initDataForReview($req): void
    {
        DB::table('reviews')->insert([
            'trip_request_id' => $req['trip_request_id'],
            'given_by'        => $req['given_by'],
            'received_by'     => $req['received_by'],
            'trip_type'       => $req['trip_type'] ?? 'ride_request',
            'rating'          => $req['rating'] ?? 5,
            'feedback'        => $req['feedback'] ?? null,
            'is_saved'        => $req['is_saved'] ?? false,
        ]);

        $review = Review::where('trip_request_id', $req['trip_request_id'])
            ->where('given_by', $req['given_by'])
            ->where('received_by', $req['received_by'])
            ->first();

        self::$reviewID = $review->id;
    }
}
