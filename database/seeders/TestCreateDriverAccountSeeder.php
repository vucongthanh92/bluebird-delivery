<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Modules\UserManagement\Entities\User;

class TestCreateDriverAccountSeeder extends Seeder
{
    public static $driverPhone;
    public static $driverPwd;

    public static $levelID;
    public static $driverID;
    public static $timeTrackID;

    public static $IsOnline;
    public static $AvailableStatus;

    protected $faker;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    public function initDriverData($req): void
    {
        if (config('app.env') !== 'testing') {
            return;
        }

        self::$levelID = Str::uuid();
        self::$driverID = Str::uuid();
        self::$driverPhone = $this->faker->unique()->numerify('+852########');
        self::$driverPwd = '12345678';

        $this->initDriverLevel();
        $this->initDriverUser();

        switch ($req['testcase_key']) {
            case 'status_offline': {
                    self::$IsOnline = '0';
                    self::$AvailableStatus = 'unavailable';
                    break;
                }
            case 'status_online': {
                    self::$IsOnline = '1';
                    self::$AvailableStatus = 'available';
                    $this->initTimeTrack();
                    $this->initTimeLog();
                    break;
                }
            case 'update_ontrip_status': {
                    self::$IsOnline = '1';
                    self::$AvailableStatus = 'on_trip';
                    $this->initTimeTrack();
                    $this->initTimeLog();
                    break;
                }
            default: {
                    self::$IsOnline = '1';
                    self::$AvailableStatus = 'available';
                    $this->initTimeTrack();
                    $this->initTimeLog();
                    break;
                }
        }

        $this->initDriverDetail();
        $this->initDriverUserAccount();
    }

    // create data driver level
    public function initDriverLevel(): void
    {
        DB::table('user_levels')->insert([
            'id'                    => self::$levelID,
            'sequence'              => 1,
            'name'                  => $this->faker->name(),
            'reward_type'           => 'loyalty_points',
            'reward_amount'         => '500',
            'image'                 => '2025-03-31-67ea192f43d4b.png',
            'targeted_ride'         => 100,
            'targeted_ride_point'   => 1000,
            'targeted_amount'       => 0,
            'targeted_amount_point' => 0,
            'targeted_cancel'       => 0,
            'targeted_cancel_point' => 0,
            'targeted_review'       => 0,
            'targeted_review_point' => 0,
            'user_type'             => 'driver',
            'is_active'             => 1,
        ]);
    }

    // create data driver account
    public function initDriverUser(): void
    {
        DB::table('users')->insert([
            'id'                    => self::$driverID,
            'full_name'             => $this->faker->name(),
            'user_level_id'         => self::$levelID,
            'first_name'            => $this->faker->name(),
            'last_name'             => $this->faker->name(),
            'email'                 => $this->faker->unique()->safeEmail(),
            'phone'                 => self::$driverPhone,
            'identification_number' => '123456',
            'identification_type'   => 'passport',
            'password'              => bcrypt(self::$driverPwd),
            'user_type'             => 'driver',
            'is_active'             => 1,
            'fcm_token'             => Str::random(50),
            'loyalty_points'        => 100,
        ]);
    }

    // create data driver detail;
    public function initDriverDetail(): void
    {
        DB::table('driver_details')->insert([
            'user_id'             => self::$driverID,
            'is_online'           => self::$IsOnline,
            'availability_status' => self::$AvailableStatus,
            'online'              => null,
            'offline'             => null,
            'online_time'         => 0,
            'accepted'            => null,
            'completed'           => null,
            'start_driving'       => null,
            'on_driving_time'     => 0,
            'idle_time'           => 0,
            'service'             => null,
        ]);
    }

    public function initTimeTrack(): void
    {
        self::$timeTrackID = DB::table('time_tracks')->insertGetId([
            'user_id'       => self::$driverID,
            'date'          => date('Y-m-d'),
            'total_online'  => 5,
            'total_offline' => 0,
            'total_idle'    => 0,
            'total_driving' => 0,
        ]);
    }

    public function initTimeLog(): void
    {
        DB::table('time_logs')->insert([
            'time_track_id' => self::$timeTrackID,
            'online_at'     => "15:31:38",
            'offline_at'    => null,
        ]);
    }

    // create data driver vehicle;
    public function initDriverVehicle(): void
    {
        DB::table('vehicles')->insert([
            'id'                   => Str::uuid(),
            'ref_id'               => (string) $this->faker->numberBetween(1, 99999),
            'brand_id'             => Str::uuid(),
            'model_id'             => Str::uuid(),
            'category_id'          => Str::uuid(),
            'licence_plate_number' => $this->faker->unique()->numerify('LPN-####'),
            'licence_expire_date'  => "2020-03-18",
            'vin_number'           => $this->faker->unique()->numerify('VIN-####'),
            'transmission'         => "AMT",
            'fuel_type'            => "petrol",
            'ownership'            => "driver",
            'driver_id'            => self::$driverID,
            "is_active"            => 1,
        ]);
    }

    // create data driver vehicle with last location;
    public function initDriverLastLocation($req): void
    {
        DB::table('user_last_locations')->insert([
            'user_id'   => self::$driverID,
            'type'      => "driver",
            'latitude'  => $req['latitude'],
            'longitude' => $req['longitude'],
            'zone_id'   => $req['zone_id'],
        ]);
    }

    public function initDriverUserAccount(): void
    {
        DB::table('user_accounts')->insert([
            'id'                  => $this->faker->uuid(),
            'user_id'             => self::$driverID,
            'payable_balance'     => 100,
            'receivable_balance'  => 1000,
            'received_balance'    => 10,
            'pending_balance'     => 500,
            'wallet_balance'      => 1000,
            'total_withdrawn'     => 20,
        ]);
    }

    public function getDriverInfo($req): User
    {
        return User::find($req['driver_id']);
    }
}
