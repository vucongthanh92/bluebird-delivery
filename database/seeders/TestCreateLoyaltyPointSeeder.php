<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TestCreateLoyaltyPointSeeder extends Seeder
{

    public function run(): void {}

    public function initLoyaltyPointsHistories($req): void
    {
        DB::table('loyalty_points_histories')->insert([
            'user_id'  => $req['user_id'] ?? Str::uuid(),
            'model'    => $req['model'] ?? 'user_level',
            'model_id' => Str::uuid(),
            'points'   => $req['points'] ?? 100,
            'type'     => $req['type'] ?? 'credit',
        ]);
    }
}
