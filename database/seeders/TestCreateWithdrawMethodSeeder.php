<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TestCreateWithdrawMethodSeeder extends Seeder
{

    public function run(): void {}

    // create data driver level
    public function initWithdrawMethod()
    {
        DB::table('withdraw_methods')->insert([
            'method_name'   => 'withdraw method 1',
            'method_fields' => json_encode([
                'input_type'  => "string",
                "input_name"  => "123456",
                "placeholder" => "method test",
                "is_required" => true,
            ]),
            'is_default'    => true,
            'is_active'     => true,
        ]);

        $withdrawMethodID = DB::getPdo()->lastInsertId();
        return $withdrawMethodID;
    }

    // create data driver level
    public function initUserWithdrawMethodInfos($req)
    {
        $id = Str::uuid();
        DB::table('user_withdraw_method_infos')->insert([
            'id'                 => $id,
            'method_name'        => $req['method_name'],
            'user_id'            => $req['user_id'],
            'withdraw_method_id' => $req['withdraw_method_id'],
            'method_info'        => $req['method_info'],
            'is_active'          => $req['is_active'],
        ]);

        return $id;
    }
}
