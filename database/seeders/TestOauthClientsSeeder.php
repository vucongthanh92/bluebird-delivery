<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestOauthClientsSeeder extends Seeder
{
    public function run(): void
    {
        if (config('app.env') !== 'testing') {
            return;
        }

        DB::table('oauth_clients')->insert([
            'id' => '9a878b41-fc9e-4789-a835-0b3ebe060778',
            'name' => 'Laravel Personal Access Client',
            'secret' => config('passport.personal_access_client.secret'),
            'redirect' => 'http://' . config('app.url'),
            'personal_access_client' => 1,
            'password_client' => 0,
            'revoked' => 0,
        ]);
        DB::table('oauth_personal_access_clients')->insert([
            'id' => 1,
            'client_id' => '9a878b41-fc9e-4789-a835-0b3ebe060778',
        ]);
    }
}
