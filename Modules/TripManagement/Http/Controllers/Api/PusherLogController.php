<?php

namespace Modules\TripManagement\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PusherMessageLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class PusherLogController extends Controller
{
    public function messageLogs(): JsonResponse 
    {
        $validator = Validator::make(request()->all(), [
            'channel_name' => 'required|string',
            'after' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json(responseFormatter(constant: DEFAULT_400, errors: errorProcessor($validator)), 400);
        }

        $query = PusherMessageLog::where('channel_name', request()->channel_name);

        if (request()->has('after')) {
            $query->where('created_at', '>=', request()->after);
        }

        $logs = $query->get();

        return response()->json(responseFormatter(constant: DEFAULT_200, content: $logs));
    }
}
