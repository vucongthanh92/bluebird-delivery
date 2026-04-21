<?php

namespace Modules\UserManagement\Http\Controllers\Api\Customer;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;
use Modules\UserManagement\Entities\User;
use Modules\UserManagement\Interfaces\CustomerInterface;
use Modules\UserManagement\Transformers\CustomerResource;

/**
 * @group Customer Management
 *
 * APIs for managing customer profiles and information
 */
class CustomerController extends Controller
{
    private CustomerInterface $customer;
    public function __construct( CustomerInterface $customer)
    {
        $this->customer = $customer;
    }

    /**
     * Get Customer Profile
     *
     * Retrieve the authenticated customer's profile information including account details, level, and trip statistics.
     *
     * @authenticated
     *
     * @response 200 scenario="Success" {
     *   "response_code": "default_200",
     *   "message": "Successfully fetched",
     *   "content": {
     *     "id": "550e8400-e29b-41d4-a716-446655440000",
     *     "first_name": "John",
     *     "last_name": "Doe",
     *     "email": "john@example.com",
     *     "phone": "+84123456789",
     *     "user_type": "customer"
     *   }
     * }
     * @response 401 scenario="Unauthorized" {
     *   "response_code": "default_401",
     *   "message": "Unauthorized"
     * }
     */
    public function profileInfo(Request $request): JsonResponse
    {
        if(strcmp($request->user()->user_type, CUSTOMER_USER_TYPES) == 0){
            $attributes = [
                'relations' => ['userAccount', 'level'],
                'withCount' => 'customerTrips',
                'withAvgRelation' => 'receivedReviews',
                'withAvgColumn' => 'rating'
            ];
            $customer = $this->customer->getBy(column:'id',value:auth()->id(), attributes: $attributes);
            $customer =  new CustomerResource($customer);

            return response()->json(responseFormatter(DEFAULT_200, $customer), 200);
        }

        return response()->json(responseFormatter(DEFAULT_401), 401);
    }

    /**
     * Update Customer Profile
     *
     * Update the authenticated customer's profile information.
     *
     * @authenticated
     *
     * @bodyParam first_name string required Customer's first name. Example: John
     * @bodyParam last_name string required Customer's last name. Example: Doe
     * @bodyParam email string Customer's email address (must be unique). Example: john@example.com
     * @bodyParam profile_image file Profile image file (jpeg, jpg, png, gif - max 10MB).
     * @bodyParam identification_type string Identification type. Enum: nid, passport, driving_license. Example: nid
     * @bodyParam identification_number string Identification number. Example: 1234567890
     * @bodyParam identity_images file[] Array of identity document images.
     *
     * @response 200 scenario="Success" {
     *   "response_code": "default_update_200",
     *   "message": "Successfully updated"
     * }
     * @response 400 scenario="Validation Error" {
     *   "response_code": "default_400",
     *   "errors": [
     *     {"field": "first_name", "message": "The first name field is required."}
     *   ]
     * }
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'unique:users,email,' . $request->user()->id,
            'profile_image' => 'image|mimes:jpeg,jpg,png,gif|max:10000',
            'identification_type' => 'in:nid,passport,driving_license',
            'identification_number' => 'sometimes',
            'identity_images' => 'sometimes|array',
            'identity_images.*' => 'image|mimes:jpeg,jpg,png,gif|max:10000',
        ]);

        if ($validator->fails()) {
            return response()->json(responseFormatter(constant: DEFAULT_400, errors: errorProcessor($validator)), 403);
        }

        $this->customer->update(attributes: $request->all(), id:$request->user()->id);

        return response()->json(responseFormatter(DEFAULT_UPDATE_200), 200);
    }
}

