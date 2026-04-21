<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Modules\UserManagement\Entities\User;

class TestCreateNotificationSeeder extends Seeder
{
    public static $userID;
    public static $notificationID;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    public function initAppNotification($req): void
    {
        DB::table('app_notifications')->insert([
            'user_id'         => $req['user_id'],
            'ride_request_id' => $req['ride_request_id'] ?? null,
            'title'           => $req['title'] ?? 'Test Notification Title',
            'description'     => $req['description'] ?? 'Test Notification Description',
            'type'            => $req['type'] ?? 'ride_request',
            'action'          => $req['action'] ?? 'ride_accepted',
        ]);
    }
}
