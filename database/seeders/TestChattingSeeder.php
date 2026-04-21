<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\ChattingManagement\Entities\ChannelList;
use Modules\ChattingManagement\Entities\ChannelUser;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

use Modules\TripManagement\Entities\TripRequest;

class TestChattingSeeder extends Seeder
{
    protected $faker;
    public static $channelID;

    public function __construct()
    {
        $this->faker = Faker::create();
    }

    public function run(): void {}

    public function initDataForChatting($req): void
    {
        // create channel + morph channelable = trip
        $this->initChannelList([
            'channelable_type' => 'Modules\TripManagement\Entities\TripRequest',
            'channelable_id' => $req['trip_request_id'],
        ]);

        // channel_users cho customer
        $this->initChannelUser([
            'user_id' => $req['customer_id'],
        ]);

        // channel_users cho driver
        $this->initChannelUser([
            'user_id' => $req['driver_id'],
        ]);

        // create conversation sample
        $this->initChannelConversation([
            'user_id' => $req['customer_id'],
            'message' => 'Hello Driver, I am waiting for you at the pickup point.',
            'is_read' => 0,
            'convable_type' => 'Modules\TripManagement\Entities\TripRequest',
            'convable_id' => $req['trip_request_id'],
        ]);
    }

    public function initChannelList($req)
    {
        self::$channelID = Str::uuid();
        DB::table('channel_lists')->insert([
            'id'             => self::$channelID,
            'channelable_type' => $req['channelable_type'] ?? 'Modules\TripManagement\Entities\TripRequest',
            'channelable_id' => $req['channelable_id'] ?? null,
            'created_at'     => now(),
        ]);

        $channel = ChannelList::query()->find(self::$channelID);
        return $channel;
    }

    public function initChannelUser($req): void
    {
        DB::table('channel_users')->insert([
            'channel_id' => self::$channelID,
            'user_id'    => $req['user_id'],
            'is_read'    => $req['is_read'] ?? 0,
        ]);
    }

    public function initChannelConversation($req): void
    {
        DB::table('channel_conversations')->insert([
           'channel_id' => self::$channelID,
            'user_id'    => $req['user_id'],
            'message'    => $req['message'] ?? $this->faker->text(100),
            'is_read'    => $req['is_read'] ?? 0,
            'convable_type' => $req['convable_type'] ?? 'Modules\TripManagement\Entities\TripRequest',
            'convable_id' => $req['convable_id'] ?? null,
        ]);
    }
}
