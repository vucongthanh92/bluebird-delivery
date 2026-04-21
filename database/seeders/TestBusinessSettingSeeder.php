<?php

namespace Database\Seeders;

use Ramsey\Uuid\Uuid;
use Illuminate\Database\Seeder;
use Modules\BusinessManagement\Entities\BusinessSetting;
use Modules\BusinessManagement\Entities\SocialLink;
use Modules\BusinessManagement\Entities\CancellationReason;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class TestBusinessSettingSeeder extends Seeder
{
    public static $configID;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void
    {
        if (config('app.env') !== 'testing') {
            return;
        }

        DB::table('business_settings')->insert([
            // driver settings
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'driver_level',
                'value' => json_encode("1"),
                'settings_type' => 'driver_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'driver_review',
                'value' => json_encode("1"),
                'settings_type' => 'driver_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'loyalty_points',
                'value' => json_encode(['points' => "1", "status" => 1]),
                'settings_type' => 'driver_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'type',
                'value' => json_encode("loyalty_point"),
                'settings_type' => 'driver_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'driver_self_registration',
                'value' => json_encode("1"),
                'settings_type' => 'business_information',
            ],

            // customer settings
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'driver_level',
                'value' => json_encode("1"),
                'settings_type' => 'customer_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'driver_review',
                'value' => json_encode("1"),
                'settings_type' => 'customer_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'loyalty_points',
                'value' => json_encode(['points' => "1", "status" => 1]),
                'settings_type' => 'customer_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'type',
                'value' => json_encode("loyalty_point"),
                'settings_type' => 'customer_settings',
            ],

            // setup business setting for general
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'server_key',
                'value' => base64_decode(env("GOOGLE_SA_ENCODE_KEY")),
                'settings_type' => 'notification_settings',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'business_name',
                'value' => json_encode("123-go"),
                'settings_type' => 'business_information',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'business_logo',
                'value' => json_encode("2024-09-16-66e80c1eceded.png"),
                'settings_type' => 'business_information',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'header_logo',
                'value' => json_encode("2024-09-16-66e80c1eceded.png"),
                'settings_type' => 'business_information',
            ],
            [
                'id' => Uuid::uuid4(),
                'key_name' => 'customer_verification',
                'value' => json_encode("1"),
                'settings_type' => 'business_information',
            ]
        ]);
    }

    // Initialize Business Setting
    public function initBusinessSetting($req)
    {
        self::$configID = Str::uuid();

        BusinessSetting::query()->create([
            'id'            => self::$configID,
            'key_name'      => $req['key_name'],
            'value'         => $req['value'],
            'settings_type' => $req['settings_type'],
        ]);

        return BusinessSetting::query()->where('key_name', $req['key_name'])->first();
    }

    // Initialize Social Link
    public function initDataSocialLink($req)
    {
        SocialLink::query()->create([
            'name'      => $req['name'],
            'link'      => $req['link'],
            'is_active' => $req['is_active'],
        ]);

        return SocialLink::query()->where('name', $req['name'])->first();
    }

    // Initialize Cancellation Reason
    public function initDataCancellationReason($req)
    {
        CancellationReason::query()->create([
            'title'      => $req['title'],
            'cancellation_type' => $req['cancellation_type'] ?: 'accepted_ride',
            'user_type' => $req['user_type'] ?: 'customer',
            'is_active' => $req['is_active'],
        ]);

        return CancellationReason::query()->where('title', $req['title'])->first();
    }
}
