<?php

namespace Modules\TripManagement\Lib;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Trait PolylineProcessingTrait
 * This trait provides methods to process and compare coordinates from a polyline.
 * It decodes a polyline, compares coordinates, and retrieves location names using Google Maps API
 * based on the provided coordinates.
 */
trait CoordinatesReconcilerTrait
{
    /**
     * Process and compare coordinates from a polyline
     *
     * @param string $pickupCoordinates Pickup coordinates in format "[lat,lon]"
     * @param string $destinationCoordinates Destination coordinates in format "[lat,lon]"
     * @param string $encodedPolyline The encoded polyline string
     * @return array|null Returns updated coordinates or null if no difference found
     */
    public function reconcile($pickupCoordinates, $destinationCoordinates, $encodedPolyline)
    {

        // Parse input coordinates
        $pickup = json_decode($pickupCoordinates, true);
        $destination = json_decode($destinationCoordinates, true);

        // Decode polyline to get array of coordinates
        $polylineCoordinates = $this->decodePolyline($encodedPolyline);

        // Safety check - polyline should have at least 2 points
        if (count($polylineCoordinates) < 2) {
            return null;
        }

        // Get first and last points from polyline
        $firstPoint = $polylineCoordinates[0];
        $lastPoint = $polylineCoordinates[count($polylineCoordinates) - 1];

        // Initialize result array
        $result = [
            'pickup_coordinates' => null,
            'destination_coordinates' => null
        ];

        // Flag to track if any changes were made
        $hasChanges = false;

        // Compare pickup coordinates with first point in polyline
        if (!$this->coordinatesAreEqual($pickup, $firstPoint)) {
            $locationInfo = $this->getDetailLocationName($firstPoint[0], $firstPoint[1]);
            if (is_array($locationInfo) && isset($locationInfo['location'])) {
                $result['pickup_coordinates'] = [
                    'point' => [$locationInfo['location']['lat'], $locationInfo['location']['lng']],
                    'name' => $locationInfo['address'],
                ];
                $hasChanges = true;
            }
        }

        // Compare destination coordinates with last point in polyline
        if (!$this->coordinatesAreEqual($destination, $lastPoint)) {
            $locationInfo = $this->getDetailLocationName($lastPoint[0], $lastPoint[1]);
            if (is_array($locationInfo) && isset($locationInfo['location'])) {
                $result['destination_coordinates'] = [
                    'point' => [$locationInfo['location']['lat'], $locationInfo['location']['lng']],
                    'name' => $locationInfo['address'],
                ];
                $hasChanges = true;
            }
        }

        // Return result if changes were found, otherwise null
        return $hasChanges ? $result : null;
    }

    /**
     * Decodes a Google Maps encoded polyline string into an array of coordinates
     *
     * @param string $encodedPolyline The encoded polyline string
     * @return array Array of coordinates with format [[lat, lng], [lat, lng], ...]
     */
    protected function decodePolyline($encodedPolyline)
    {
        $points = [];
        $i = 0;
        $previous = [0, 0];

        // While we have characters to process
        while ($i < strlen($encodedPolyline)) {
            $shift = $result = 0x00;

            // Process latitude
            do {
                $b = ord($encodedPolyline[$i++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);

            $dlat = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $previous[0] += $dlat;

            // Process longitude
            $shift = $result = 0x00;
            do {
                $b = ord($encodedPolyline[$i++]) - 63;
                $result |= ($b & 0x1f) << $shift;
                $shift += 5;
            } while ($b >= 0x20);

            $dlng = (($result & 1) ? ~($result >> 1) : ($result >> 1));
            $previous[1] += $dlng;

            // Add the decoded point
            $points[] = [
                $previous[0] / 100000.0,
                $previous[1] / 100000.0
            ];
        }

        return $points;
    }

    /**
     * Check if two coordinate pairs are within a specified physical distance
     *
     * @param array $coord1 First coordinate [lat, lng]
     * @param array $coord2 Second coordinate [lat, lng]
     * @param float $distanceInMeters Maximum distance in meters (default 100m)
     * @return bool True if coordinates are within the specified distance
     */
    protected function coordinatesAreEqual($coord1, $coord2, $distanceInMeters = 100)
    {
        // Convert degrees to radians
        $lat1 = deg2rad($coord1[0]);
        $lon1 = deg2rad($coord1[1]);
        $lat2 = deg2rad($coord2[0]);
        $lon2 = deg2rad($coord2[1]);

        // Haversine formula
        $latDelta = $lat2 - $lat1;
        $lonDelta = $lon2 - $lon1;
        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($lat1) * cos($lat2) *
            sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distance = EARTH_RADIUS * $c;

        // Return true if distance is less than or equal to the specified tolerance
        return $distance <= $distanceInMeters;
    }

    /**
     * Calculate distance between two coordinate pairs in meters
     *
     * @param array $coord1 First coordinate [lat, lng]
     * @param array $coord2 Second coordinate [lat, lng]
     * @return float Distance in meters
     */
    protected function calculateDistance($coord1, $coord2)
    {
        // Convert degrees to radians
        $lat1 = deg2rad($coord1[0]);
        $lon1 = deg2rad($coord1[1]);
        $lat2 = deg2rad($coord2[0]);
        $lon2 = deg2rad($coord2[1]);

        // Haversine formula
        $latDelta = $lat2 - $lat1;
        $lonDelta = $lon2 - $lon1;
        $a = sin($latDelta / 2) * sin($latDelta / 2) +
            cos($lat1) * cos($lat2) *
            sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        // Return distance in meters
        return EARTH_RADIUS * $c;
    }

    /**
     * Get the nearest location name using Google Maps Geocoding API
     *
     * @param float $lat Latitude
     * @param float $lng Longitude
     * @param int $radius Search radius in meters (default 50)
     * @return string Nearest location name or empty string if not found
     */
    public function getDetailLocationName($lat, $lng, $radius = 100)
    {
        // Get Google Maps API key from business config
        $mapKey = businessConfig(GOOGLE_MAP_API)?->value['map_api_key_server'] ?? null;
        if (!$mapKey) {
            return '';
        }

        try {
            // Use Google Maps Geocoding API as fallback
            $response = Http::get(MAP_API_BASE_URI . '/geocode/json', [
                'latlng' => $lat . ',' . $lng,
                'key' => $mapKey,
                'language' => 'en',
                'result_type' => 'street_address|airport',
                'location_type' => 'ROOFTOP|RANGE_INTERPOLATED'
            ]);

            $data = $response->json();

            // Check if we got valid results
            if (isset($data['results']) && count($data['results']) > 0) {
                // Find the closest result by comparing distances
                $closestResult = null;
                $minDistance = PHP_FLOAT_MAX;

                foreach ($data['results'] as $result) {
                    if (isset($result['geometry']) && isset($result['geometry']['location'])) {
                        $resultLat = $result['geometry']['location']['lat'];
                        $resultLng = $result['geometry']['location']['lng'];

                        // Calculate distance using our existing method
                        $distance = $this->calculateDistance(
                            [$lat, $lng],
                            [$resultLat, $resultLng]
                        );

                        // Update closest result if this one is nearer
                        if ($distance < $minDistance && $distance <= $radius) {
                            $minDistance = $distance;
                            $closestResult = $result;
                        }
                    }
                }

                // Return the closest result's address and geometry
                if ($closestResult) {
                    Log::debug("Found nearest geocoded location at {$minDistance}m distance");
                    return [
                        'address' => $closestResult['formatted_address'],
                        'location' => $closestResult['geometry']['location'] ?? [
                            'lat' => $lat,
                            'lng' => $lng
                        ]
                    ];
                }

                // Fallback to first result if calculation fails
                $firstResult = $data['results'][0];
                return [
                    'address' => $firstResult['formatted_address'] ?? '',
                    'location' => $firstResult['geometry']['location'] ?? [
                        'lat' => $lat,
                        'lng' => $lng
                    ]
                ];
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Error in fallback location name retrieval: ' . $e->getMessage());
            return null;
        }
    }
}
