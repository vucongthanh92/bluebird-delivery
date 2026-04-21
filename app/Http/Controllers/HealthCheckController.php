<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\HealthCheckEvent;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\DB;
use Modules\BusinessManagement\Service\Interface\FirebasePushNotificationServiceInterface;
use App\Jobs\TestSendPushNotificationJob;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\PusherNotification;

class HealthCheckController extends Controller
{
    protected $firebasePushNotificationService;

    public function __construct(FirebasePushNotificationServiceInterface $firebasePushNotificationService)
    {
        $this->firebasePushNotificationService = $firebasePushNotificationService;
    }

    public function checkWebSocket(Request $request)
    {
        $message = $request->input('message');
        event(new HealthCheckEvent($message));

        return response()->json([
            'status' => 200,
            "success"=>true,
            "message" => $message,
        ]);
    }

    public function checkRedisCache(Request $request)
    {
        $message = $request->input('message');
        $keyCache = 'healthcheck_key';

        try {
            Redis::ping();
            Redis::setex($keyCache, 120, $message);

            $valCache = Redis::get($keyCache);

            return response()->json([
                'status' => 200,
                "success"=>true,
                "message" => $valCache,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                "success"=>false,
                "message" => $e->getMessage(),
            ]);
        }
    }

    public function checkNotificationFCM(Request $request)
    {
        $userID = $request->input('id');
        $title = $request->input('title');
        $content = $request->input('content');

        try {
            $user = DB::table('users')->where('id', $userID)->first();
            $this->firebasePushNotificationService->create(data:[
                'name' => date('Y-m-d H:i:s', time()),
                'value' => $content,
                'status' => 0,
            ]);

            $notification = [
                'fcm_token' => $user->fcm_token,
                'title' => translate($title),
                'description' => translate($content),
                'ride_request_id' => null,
                'type' => 'test',
                'user_id' => $user->id,
                'action' => 'test'
            ];

            dispatch(new TestSendPushNotificationJob($notification));

        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                "success"=>false,
                "message" => $e->getMessage(),
            ]);
        }

        return response()->json([
            'status' => 200,
            "success"=>true
        ]);
    }

    public function checkNotificationPusher(Request $request)
    {
        $userID = $request->input('user_id');
        $message = $request->input('message');

        try {
            $user = User::find($userID);
            $user->notify(new PusherNotification($message));
        } catch (\Exception $e) {
            return response()->json([
                'status' => 500,
                "success"=>false,
                "message" => $e->getMessage(),
            ]);
        }

        return response()->json([
            'status' => 200,
            "success"=>true
        ]);
    }
}
