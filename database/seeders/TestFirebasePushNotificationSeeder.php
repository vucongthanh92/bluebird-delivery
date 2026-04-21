<?php

namespace Database\Seeders;

use Modules\BusinessManagement\Entities\FirebasePushNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\ReviewModule\Entities\Review;
use Illuminate\Support\Str;

class TestFirebasePushNotificationSeeder extends Seeder
{
    public function run(): void {}

    public function initFirebasePushNotification($req): void
    {
        FirebasePushNotification::query()->create([
            'name'   => $req['name'] ?: Str::random(10),
            'value'  => $req['value'] ?: Str::random(20),
            'status' => $req['status'] ?? true,
        ]);
    }
}
