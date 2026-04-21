<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\UserManagement\Database\Factories\UserManagementFactory;
use Modules\UserManagement\Entities\User;

class TestCreateCustomerAccountSeeder extends Seeder
{
    public static $levelID;
    public static $customerID;
    public static $customerPhone;
    public static $customerPwd;

    public function run(): void {}

    public function createdCustomerLevel(): void
    {
        self::$levelID = Str::uuid();

        DB::table('user_levels')->insert([
            'id'                    => self::$levelID,
            'sequence'              => 1,
            'name'                  => 'level 1',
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
            'user_type'             => 'customer',
            'is_active'             => 1,
        ]);
    }

    public function createCustomer(): void
    {
        $this->createdCustomerLevel();

        self::$customerID = Str::uuid();
        self::$customerPhone = (new UserManagementFactory())->getCustomerPhone();
        self::$customerPwd = '12345678';

        DB::table('users')->insert([
            'id'                    => self::$customerID,
            'full_name'             => 'Customer 01',
            'user_level_id'         => self::$levelID,
            'first_name'            => 'customer',
            'last_name'             => '01',
            'email'                 => 'francis.vu@notail.com',
            'phone'                 => self::$customerPhone,
            'identification_number' => '7014828',
            'identification_type'   => 'passport',
            'password'              => bcrypt(self::$customerPwd),
            'user_type'             => 'customer',
            'is_active'             => 1,
            'current_language_key'  => 'en',
            'fcm_token'             => Str::random(50),
            'loyalty_points'        => $req['loyalty_points'] ?? 1000,
        ]);
    }

    public function getCustomerInfo($req): User
    {
        $this->createdCustomerLevel();

        return User::factory()->create([
            'user_type'      => 'customer',
            'loyalty_points' => $req['loyalty_points'] ?? 1000,
            'user_level_id'  => $req['user_level_id'] ?? self::$levelID ?? null,
            'is_active'      => 1
        ]);
    }

    public function initCustomerUserAccount($req): void
    {
        DB::table('user_accounts')->insert([
            'id'                  => Str::uuid(),
            'user_id'             => $req['user_id'],
            'payable_balance'     => $req['payable_balance'] ?? 2492.75,
            'receivable_balance'  => $req['receivable_balance'] ?? 0,
            'received_balance'    => $req['received_balance'] ?? 7062.79,
            'pending_balance'     => $req['pending_balance'] ?? 0,
            'wallet_balance'      => $req['wallet_balance'] ?? 0,
        ]);
    }


    public function initCustomerAddress($req)
    {
        DB::table('user_address')->insert([
            'user_id'              => $req['user_id'],
            'zone_id'              => $req['zone_id'],
            'latitude'             => $req['latitude'] ?? 0,
            'longitude'            => $req['longitude'] ?? 0,
            'city'                 => $req['city'] ?? '',
            'street'               => $req['street'] ?? '',
            'house'                => $req['house'] ?? '',
            'zip_code'             => $req['zip_code'] ?? '',
            'country'              => $req['country'] ?? 'HK',
            'contact_person_name'  => $req['contact_person_name'] ?? 'test',
            'contact_person_phone' => $req['contact_person_phone'] ?? '12345678',
            'address'              => $req['address'] ?? '',
            'address_label'        => $req['address_label'] ?? '',
        ]);

        return DB::table('user_address')->where('user_id', $req['user_id'])->first()->id;
    }
}
