<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TestCreateTripRequestSeeder extends Seeder
{
    public static $tripRequestId;
    public static $customerId;
    public static $driverId;
    public static $fareBiddingId;

    public function run(): void {}

    public function initTripRequest($req): void
    {
        self::$tripRequestId = Str::uuid();
        self::$customerId = $req['customer_id'];

        DB::table('trip_requests')->insert([
            'id'                  => self::$tripRequestId,
            'ref_id'              => '100085',
            'customer_id'         => self::$customerId,
            'driver_id'           => $req['driver_id'] ?? null,
            'vehicle_category_id' => $req['vehicle_category_id'] ?? null,
            'zone_id'             => $req['zone_id'],
            'estimated_fare'      => $req['estimated_fare'],
            'actual_fare'         => $req['actual_fare'],
            'estimated_distance'  => $req['estimated_distance'],
            'paid_fare'           => $req['paid_fare'] ?? 0,
            'encoded_polyline'    => "_eggCep_xTLsJ?o@PaAIk@K[M[Ue@_AmA_A_BOe@Qs@B[EaAG{Ai@SeCHcA?O@w@v@g@`@y@hAf@f@h@n@jAnAt@hAh@fAl@fA`@z@l@tAr@tBh@lBNj@H^FHJLLFX@~CaApAGpDJlCLrDNb@CJA\S`A{@bEcFfFsFxBcC~@iAl@e@PGN?v@@p@XFGFCRCRDJHHP@RETKNQFS?KCMIGMCO?G?CMEOEMEYIYB[Pc@ZcBnBkArA_FzFgCxCuAtAWV_@R}@XeADwCKcCIsAI{AEeAB_@HSDyA\\",
            'payment_method'      => "cash",
            'payment_status'      => $req['payment_status'] ?? "unpaid",
            'rise_request_count'  => 0,
            'type'                => $req['type'] ?? 'ride_request',
            'current_status'      => $req['current_status'] ?? 'pending',
            'checked'             => 0,
            'tips'                => 0,
            'is_paused'           => 0,
            'otp'                 => $req['otp'] ?? '0000',
            'created_at'          => $req['created_at'] ?? now(),
            'updated_at'          => $req['updated_at'] ?? now(),
        ]);

        $this->initTripRequestCoordinates();
        $this->initTripRequestFee();
        $this->initTripStatus();
        $this->initTripRequestTimes();
    }

    public function initTripRequestCoordinates(): void
    {
        DB::table('trip_request_coordinates')->insert([
            'trip_request_id'              => self::$tripRequestId,
            'pickup_coordinates'           => DB::raw("ST_PointFromText('POINT(114.199237 22.324206)')"),
            'pickup_address'               => '85FX+MM Kai Tak, Hong Kong',
            'is_reached_destination'       => 0,
            'destination_address'          => '85FX+MM Kai Tak, Hong Kong',
            'int_coordinate_1'             => null,
            'is_reached_1'                 => 0,
            'int_coordinate_2'             => null,
            'is_reached_2'                 => 0,
            'drop_coordinates'             => DB::raw("ST_PointFromText('POINT(114.199237 22.324206)')"),
            'destination_coordinates'      => DB::raw("ST_PointFromText('POINT(114.199237 22.324206)')"),
            'intermediate_addresses'       => '"[\n {\n \"address\": \"85FX+MM Kai Tak, Hong Kong\",\n \"entrance\": \"gate 1\"\n },\n {\n \"address\": \"Hong Kong, Kai Tak, Airside, Kai Tak Station\",\n \"entrance\": \"gate 2\"\n }\n]"',
        ]);
    }

    public function initFareBidding($req): void
    {
        self::$driverId = $req['driver_id'];
        self::$fareBiddingId = Str::uuid();

        DB::table('fare_biddings')->insert([
            'id'              => self::$fareBiddingId,
            'trip_request_id' => self::$tripRequestId,
            'driver_id'       => self::$driverId,
            'customer_id'     => self::$customerId,
            'bid_fare'        => 60,
            'is_ignored'      => 0,
        ]);
    }

    public function updateCustomerAcceptBidding($req): void
    {
        DB::table('trip_requests')
            ->where('id', $req['trip_request_id'])
            ->update([
                'driver_id'      => $req['driver_id'],
                'estimated_fare' => $req['bid_fare'],
                'actual_fare'    => $req['bid_fare'],
                'current_status' => "accepted",
                'otp'            => '0000',
            ]);

        DB::table('driver_details')
            ->where('user_id', $req['driver_id'])
            ->update([
                'availability_status' => 'on_trip',
            ]);
    }

    public function initTripRequestFee(): void
    {
        DB::table('trip_request_fees')->insert([
            'trip_request_id'  => self::$tripRequestId,
            'cancellation_fee' => 0,
            'waiting_fee'      => 0,
            'idle_fee'         => 0,
            'delay_fee'        => 0,
            'vat_tax'          => 10,
            'tips'             => 1,
            'admin_commission' => 0,
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);
    }

    public function initTripStatus(): void
    {
        DB::table('trip_status')->insert([
            'trip_request_id'  => self::$tripRequestId,
            'customer_id'      => self::$customerId,
            'driver_id'        => null,
            'pending'          => '2025-08-19 14:45:34',
            'accepted'         => '2025-08-19 14:45:48',
            'ongoing'          => '2025-08-19 15:16:28',
            'completed'        => null,
        ]);
    }

    // need to init trip request times for broadcasting auth
    public function initTripRequestTimes(): void
    {
        DB::table('trip_request_times')->insert([
            'trip_request_id'     => self::$tripRequestId,
            'estimated_time'      => 36.52,
            'actual_time'         => 1.03,
            'waiting_time'        => null,
            'delay_time'          => 0,
            'idle_timestamp'      => null,
            'idle_time'           => 0,
            'driver_arrival_time' => 0,
            'driver_arrival_timestamp' => null,
        ]);
    }

    // need to init temp trip notification for broadcasting auth
    public function initTempTripNotifications($req): void
    {
        DB::table('temp_trip_notifications')->insert([
            'trip_request_id' => self::$tripRequestId,
            'user_id'         => $req['driver_id'],
        ]);
    }
}
