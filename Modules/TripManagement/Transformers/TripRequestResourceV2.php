<?php

namespace Modules\TripManagement\Transformers;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\ParcelManagement\Transformers\InformationResource;
use Modules\ParcelManagement\Transformers\UserResource;
use Modules\PromotionManagement\Transformers\CouponResource;
use Modules\PromotionManagement\Transformers\DiscountResource;
use Modules\UserManagement\Transformers\CustomerResource;
use Modules\UserManagement\Transformers\DriverResource;
use Modules\VehicleManagement\Transformers\VehicleModelResource;
use Modules\VehicleManagement\Transformers\VehicleCategoryResource;
use Modules\VehicleManagement\Transformers\VehicleResource;
use Modules\ZoneManagement\Transformers\ZoneResource;

class TripRequestResourceV2 extends JsonResource
{
    public static $key = false;

    public static function setData($key)
    {
        self::$key = $key;
        return __CLASS__;
    }

    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        $fee = [];
        $trip_request = [
            'id' => $this->id,
            'ref_id' => $this->ref_id,
            'customer' => CustomerResource::make($this->whenLoaded('customer')),
            'driver' => DriverResource::make($this->whenLoaded('driver')),
            'vehicle_category' => VehicleCategoryResource::make($this->whenLoaded('vehicleCategory')),
            'vehicle' => VehicleResource::make($this->whenLoaded('vehicle')),
            'zone' => ZoneResource::make($this->whenLoaded('zone')),
            'model' => VehicleModelResource::make($this->whenLoaded('vehicle.model')),
            'estimated_fare' => $this->current_status == CANCELLED ? 0 : round((float)$this->estimated_fare, 2),
            'actual_fare' => $this->current_status == CANCELLED ? 0 : $this->actual_fare,
            'discount_actual_fare' => $this->discount_actual_fare,
            'estimated_distance' => $this->estimated_distance,
            'paid_fare' => $this->current_status == CANCELLED ? 0 : round((float)$this->paid_fare, 2),
            'actual_distance' => round((float)$this->actual_distance, 2),
            'accepted_by' => $this->accepted_by,
            'payment_status' => $this->payment_status,
            'payment_method' => $this->payment_method,
            'coupon_amount' => round((float)$this->coupon_amount, 2),
            'discount' => $this->discount_id === null ? null : DiscountResource::make($this->discount),
            'discount_amount' => $this->discount_amount === null ? null : round((float)$this->discount_amount, 2),
            'note' => $this->note,
            'otp' => $this->otp,
            'rise_request_count' => $this->rise_request_count,
            'type' => $this->type,
            'created_at' => $this->created_at,
            'entrance' => $this->entrance,
            'pickup_entrance' => $this->pickup_entrance,
            'encoded_polyline' => $this->encoded_polyline,
            'customer_review' => !($this->customerReceivedReview == null),
            'driver_review' => !($this->driverReceivedReview == null),
            'customer_avg_rating' => $this->customer_received_reviews_avg_rating,
            'driver_avg_rating' => $this->driver_received_reviews_avg_rating,
            'current_status' => $this->current_status,
            'is_paused' => (bool)$this->is_paused,
            'fare_biddings' => FareBiddingResource::collection($this->whenLoaded('fare_biddings')),
            'parcel_information' => InformationResource::make($this->whenLoaded('parcel')),
            'parcel_user_info' => UserResource::collection($this->whenLoaded('parcelUserInfo')),
            'coupon' => $this->coupon_id === null ? null : CouponResource::make($this->coupon),
            'tripStatus' => TripStatusResource::make($this->whenLoaded('tripStatus')),
            'screenshot' => $this->map_screenshot,
            'expired_review' => $this->expired_review,
            'customer_rating' => $this->customerReceivedReview->rating ?? null,
            'driver_rating' => $this->driverReceivedReview->rating ?? null,
            'pickup_distance' => $this->pickup_distance ?? 0,
            'pickup_time' => $this->pickup_time ?? 0,
        ];

        $coordinate = [];
        if ($this->coordinate()->exists()) {
            $coordinate = [
                'pickup_coordinates' => $this->whenLoaded('coordinate', function () {
                    return $this->coordinate->pickup_coordinates ? $this->coordinate->pickup_coordinates : null;
                }),
                'pickup_address' => $this->whenLoaded('coordinate', $this->coordinate->pickup_address),
                'destination_coordinates' => $this->whenLoaded('coordinate', $this->coordinate->destination_coordinates),
                'destination_address' => $this->whenLoaded('coordinate', $this->coordinate->destination_address),
                'start_coordinates' => $this->whenLoaded('coordinate', $this->coordinate->start_coordinates),
                'drop_coordinates' => $this->whenLoaded('coordinate', function () {
                    return $this->coordinate->drop_coordinates ? $this->coordinate->drop_coordinates : null;
                }),
                'driver_accept_coordinates' => $this->whenLoaded('coordinate', function () {
                    return $this->coordinate->driver_accept_coordinates ? $this->coordinate->driver_accept_coordinates : null;
                }),
                'customer_request_coordinates' => $this->whenLoaded('coordinate', function () {
                    return $this->coordinate->customer_request_coordinates ? $this->coordinate->customer_request_coordinates : null;
                }),
                'intermediate_coordinates' => ($this->whenLoaded('coordinate', function () {
                    return json_decode($this->coordinate->intermediate_coordinates, true);
                })),
                'intermediate_addresses' => $this->whenLoaded('coordinate', function () {
                    return json_decode($this->coordinate->intermediate_addresses, true);
                }),
                'is_reached_destination' => (bool)$this->whenLoaded('coordinate', $this->coordinate->is_reached_destination),
                'is_reached_1' => (bool)$this->whenLoaded('coordinate', $this->coordinate->is_reached_1),
                'is_reached_2' => (bool)$this->whenLoaded('coordinate', $this->coordinate->is_reached_2),

                // add more 2 fields for int_coordinate_1 and int_coordinate_2 to get location of middle waypoints
                'int_coordinate_1' => $this->whenLoaded('coordinate', function () {
                    return $this->coordinate->int_coordinate_1 ? $this->coordinate->int_coordinate_1 : null;
                }),
                'int_coordinate_2' => $this->whenLoaded('coordinate', function () {
                    return $this->coordinate->int_coordinate_2 ? $this->coordinate->int_coordinate_2 : null;
                }),
            ];
        }

        if ($this->fee()->exists()) {
            $fee = [
                'waiting_fee' => round((float)$this->fee->waiting_fee, 2),
                'waited_by' => $this->fee->waited_by,
                'idle_fee' => round((float)$this->fee->idle_fee, 2),
                'delay_fee' => round((float)$this->fee->delay_fee, 2),
                'delayed_by' => $this->fee->delayed_by,
                'cancellation_fee' => round((float)$this->fee->cancellation_fee, 2),
                'cancelled_by' => $this->fee->cancelled_by,
                'vat_tax' => $this->current_status == CANCELLED ? 0 : round((float)$this->fee->vat_tax, 2),
                'admin_commission' => round((float)$this->fee->admin_commission, 2),
                'tips' => round((float)$this->fee->tips, 2),
                'distance_wise_fare' => $this->current_status == CANCELLED ? 0 : $this->whenAppended('distance_wise_fare', $this->distance_wise_fare()),
            ];

            switch (self::$key) {
                case 'distance_wise_fare':
                    $fee = ['distance_wise_fare' => $this->current_status == CANCELLED ? 0 : round($this->distance_wise_fare(), 2)];
                    break;
            }
        }

        $time = [];
        if ($this->time()->exists()) {
            $time = [
                'waiting_time' => round((float)$this->time->waiting_time, 2),
                'delay_time' => round((float)$this->time->delay_time, 2),
                'idle_time' => round((float)$this->time->idle_time),
                'actual_time' => round((float)$this->time->actual_time, 2),
                'estimated_time' => round((float)$this->time->estimated_time, 2),
            ];
        }
        return array_merge($trip_request, $coordinate, $fee, $time);
    }
}
