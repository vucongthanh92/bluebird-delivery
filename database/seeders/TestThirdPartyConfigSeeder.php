<?php

namespace Database\Seeders;

use Modules\Gateways\Entities\Setting;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class TestThirdPartyConfigSeeder extends Seeder
{
    public static $configID;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    public function initData($req): void
    {
        self::$configID = Str::uuid();

        Setting::query()->create([
            'id'              => self::$configID,
            'key_name'        => $req['key_name'],
            'live_values'     => $req['live_values'],
            'test_values'     => $req['test_values'],
            'settings_type'   => $req['settings_type'],
            'mode'            => $req['mode'] ?? 'test',
            'is_active'       => $req['is_active'] ?? true,
            'additional_data' => $req['additional_data'] ?? null,
        ]);
    }
}
