<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class TestCreateTransactionSeeder extends Seeder
{
    public static $trxID;

    public function run(): void {}

    public function initTransaction($userID): void
    {
        self::$trxID = Uuid::uuid4();

        DB::table('transactions')->insert([
            'id'           => self::$trxID,
            'attribute_id' => Uuid::uuid4(),
            'attribute'    => "driver_earning",
            'debit'        => 0,
            'credit'       => 12.75,
            'balance'      => 12.75,
            'user_id'      => $userID,
            'account'      => "received_balance",
            'trx_ref_id'   => Uuid::uuid4(),
        ]);
    }

    public function createTransactionWithParam($req): void
    {
        DB::table('transactions')->insert([
            'id'           => Uuid::uuid4(),
            'attribute_id' => $req['attribute_id'] ?? Uuid::uuid4(),
            'attribute'    => $req['attribute'] ?? "driver_earning",
            'debit'        => $req['debit'] ?? 0,
            'credit'       => $req['credit'] ?? 0,
            'balance'      => $req['balance'] ?? 0,
            'user_id'      => $req['user_id'],
            'account'      => $req['account'] ?? "received_balance",
            'trx_ref_id'   => $req['trx_ref_id'] ?? null,
        ]);
    }
}
