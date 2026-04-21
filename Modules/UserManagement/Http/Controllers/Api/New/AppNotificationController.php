<?php

namespace Modules\UserManagement\Http\Controllers\Api\New;

use Illuminate\Contracts\Support\Renderable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\UserManagement\Service\Interface\AppNotificationServiceInterface;
use Modules\UserManagement\Transformers\AppNotificationResource;

/**
 * @group Notifications
 *
 * APIs for managing app notifications
 */
class AppNotificationController extends Controller
{
    protected $appNotificationService;
    public function __construct(AppNotificationServiceInterface $appNotificationService)
    {
        $this->appNotificationService = $appNotificationService;
    }

    /**
     * List Notifications
     *
     * Get paginated list of notifications for the authenticated user.
     *
     * @authenticated
     *
     * @queryParam limit integer required Number of items per page. Example: 10
     * @queryParam offset integer required Page offset (starts from 0). Example: 0
     *
     * @response 200 scenario="Success" {
     *   "response_code": "default_200",
     *   "message": "Successfully fetched",
     *   "content": [
     *     {
     *       "id": "550e8400-e29b-41d4-a716-446655440000",
     *       "title": "Trip Completed",
     *       "description": "Your trip has been completed successfully",
     *       "created_at": "2024-01-15T10:30:00Z"
     *     }
     *   ],
     *   "limit": 10,
     *   "offset": 0
     * }
     * @response 400 scenario="Validation Error" {
     *   "response_code": "default_400",
     *   "errors": [
     *     {"field": "limit", "message": "The limit field is required."}
     *   ]
     * }
     */
    public function index(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'limit' => 'required|numeric',
            'offset' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(responseFormatter(constant: DEFAULT_400, errors: errorProcessor($validator)), 400);
        }
        $notifications = $this->appNotificationService->getBy(criteria: ['user_id'=>auth('api')->id()], limit: $request->limit, offset: $request->offset,);
        $notifications = AppNotificationResource::collection($notifications);
        return response()->json(responseFormatter(constant: DEFAULT_200, content: $notifications, limit: $request->limit, offset: $request->offset));
    }
}

