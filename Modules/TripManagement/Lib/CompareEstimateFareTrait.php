<?php

namespace Modules\TripManagement\Lib;

use Illuminate\Http\JsonResponse;

trait CompareEstimateFareTrait
{
    public function CompareEstimateFareRideRequest($request, $categoryID, $estimateFares): null|JsonResponse
    {
        if (!$categoryID) {
            return null;
        }

        if (is_array($estimateFares->original['data']) && !array_is_list($estimateFares->original['data'])) {
            return $this->compareEstimateFare($request, $estimateFares->original['data']['estimated_fare']);
        }

        foreach ($estimateFares->original['data'] as $estimateFare) {
            if ($estimateFare['vehicle_category_id'] != $categoryID) {
                continue;
            }

            return $this->compareEstimateFare($request, $estimateFare['estimated_fare']);
        }

        return null;
    }


    /**
        * =========================================
        * common function to compare estimate fare for parcel
        * =========================================
    */
    public function CompareEstimateFareParcel($request, $categoryID, $estimateFares): null|JsonResponse
    {
        if (!$categoryID) {
            return null;
        }

        if (!array_is_list($estimateFares->original['data'])) {
            return $this->compareEstimateFare($request, $estimateFares->original['data']['estimated_fare']);
        }

        foreach ($estimateFares->original['data'] as $estimateFare) {
            if ($estimateFare['parcel_category_id'] != $categoryID) {
                continue;
            }

            return $this->compareEstimateFare($request, $estimateFare['estimated_fare']);
        }

        return null;
    }


    /**
        * =========================================
        * common function to compare estimate fare
        * =========================================
    */
    private function compareEstimateFare($request, $estimateFare): null|JsonResponse
    {
        $bidFare = $request->bid ? $request->actual_fare : $request->estimated_fare;

        /** =========================================
         * compare actual_fare in body request with estimate fare in database
         * if actual_fare is less than estimate fare then return error
         */
        if ($bidFare < $estimateFare) {
            return response()->json(responseFormatter(constant: [
                "response_code" => ACTUAL_FARE_MISMATCH_400['response_code'],
                'message' => str_replace('{estimate_fare}', $estimateFare, ACTUAL_FARE_MISMATCH_400['message']),
            ]), 403);
        }

        /** =========================================
         * compare estimated_fare in body request with estimate fare in database
         * if actual_fare is greater than estimate fare then return error
         */
        if ($bidFare > $estimateFare * MAX_ESTIMATE_FARE_TIME) {
            return response()->json(responseFormatter(constant: [
                "response_code" => ACTUAL_FARE_TOO_LARGE_403['response_code'],
                'message' => ACTUAL_FARE_TOO_LARGE_403['message'],
            ]), 403);
        }

        return null;
    }
}
