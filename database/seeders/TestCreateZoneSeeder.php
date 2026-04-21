<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TestCreateZoneSeeder extends Seeder
{
    public static $zoneID;
    public static $zoneName;

    public function run(): void
    {
        if (config('app.env') !== 'testing') {
            return;
        }

        self::$zoneID = '697a4e43-a175-4c56-878a-141654ee24a8';
        self::$zoneName = 'Hong Kong';

        DB::insert("insert into `zones`
            (`name`, `coordinates`, `id`, `updated_at`, `created_at`)
            values ('Hong Kong', ST_GeomFromText('POLYGON((114.12830283998 22.381785595122, 114.20520713685 22.376706154167, 114.28348472474 22.365276734213, 114.33704307435 22.358926651046, 114.35626914857 22.304303992041, 114.36038902162 22.245846792361, 114.31919029115 22.208980794238, 114.21756675599 22.149211885786, 114.13654258607 22.159387111582, 114.09397056459 22.177191985833, 114.07474449037 22.25220201892, 114.07611778139 22.318279266187, 114.09809043764 22.371626527815, 114.12830283998 22.381785595122))', 0, 'axis-order=long-lat'), '697a4e43-a175-4c56-878a-141654ee24a8', '2025-07-09 17:57:55', '2025-07-09 17:57:55')");

        $this->createdZoneWiseDefaultTripFare();
    }

    public function createdZoneWiseDefaultTripFare()
    {
        DB::table('zone_wise_default_trip_fares')->insert([
            'id'                           => Str::uuid(),
            'zone_id'                      => self::$zoneID,
            'base_fare'                    => 20.0,
            'base_fare_per_km'             => 10.0,
            'waiting_fee_per_min'          => 0,
            'cancellation_fee_percent'     => 0,
            'min_cancellation_fee'         => 0,
            'idle_fee_per_min'             => 1,
            'trip_delay_fee_per_min'       => 1,
            'penalty_fee_for_cancel'       => 0,
            'fee_add_to_next'              => 0,
            'category_wise_different_fare' => 1,
        ]);

        return DB::table('zone_wise_default_trip_fares')->where('zone_id', self::$zoneID)->first();
    }

    public function CreateNewZone($req = [])
    {
        $zoneID = Str::uuid();
        $zoneName = Str::random(50);
        $status = $req['is_active'] ?? 1;
        $deletedAt = $req['deleted_at'] ?? null;

        if ($deletedAt !== null) {
            DB::insert("INSERT INTO `zones` (`name`, `coordinates`, `id`, `is_active`, `updated_at`, `created_at`, `deleted_at`)
                VALUES ('$zoneName', ST_GeomFromText('POLYGON((114.12830283998 22.381785595122, 114.20520713685 22.376706154167, 114.28348472474 22.365276734213, 114.33704307435 22.358926651046, 114.35626914857 22.304303992041, 114.36038902162 22.245846792361, 114.31919029115 22.208980794238, 114.21756675599 22.149211885786, 114.13654258607 22.159387111582, 114.09397056459 22.177191985833, 114.07474449037 22.25220201892, 114.07611778139 22.318279266187, 114.09809043764 22.371626527815, 114.12830283998 22.381785595122))', 0, 'axis-order=long-lat'),
                '$zoneID', $status,
                '2025-07-09 17:57:55', '2025-07-09 17:57:55', '$deletedAt')"
            );
        } else {
            DB::insert("INSERT INTO `zones` (`name`, `coordinates`, `id`, `is_active`, `updated_at`, `created_at`)
                VALUES ('$zoneName', ST_GeomFromText('POLYGON((114.12830283998 22.381785595122, 114.20520713685 22.376706154167, 114.28348472474 22.365276734213, 114.33704307435 22.358926651046, 114.35626914857 22.304303992041, 114.36038902162 22.245846792361, 114.31919029115 22.208980794238, 114.21756675599 22.149211885786, 114.13654258607 22.159387111582, 114.09397056459 22.177191985833, 114.07474449037 22.25220201892, 114.07611778139 22.318279266187, 114.09809043764 22.371626527815, 114.12830283998 22.381785595122))', 0, 'axis-order=long-lat'),
                '$zoneID', $status,
                '2025-07-09 17:57:55', '2025-07-09 17:57:55')"
            );
        }

        return (object)[
            'zoneID' => $zoneID,
            'zoneName' => $zoneName,
        ];
    }
}
