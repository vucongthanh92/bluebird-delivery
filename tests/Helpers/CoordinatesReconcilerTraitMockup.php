<?php

namespace Tests\Helpers;

use Illuminate\Support\Facades\Http;

trait CoordinatesReconcilerTraitMockup
{
    /**
     * Setup mocks cho CoordinatesReconciler testing
     */
    protected function setupCoordinatesReconcilerMocks(): void
    {
        $this->mockHttpResponses();
        $this->defineRequiredConstants();
    }

    protected function getDetailLocationName($lat, $lng, $radius = 100)
    {
        if (abs($lat - 22.324206056622) < 0.001 && abs($lng - 114.19923707843) < 0.001) {
            return [
                'address' => 'HCM',
                'location' => [
                    'lat' => 22.324206056622,
                    'lng' => 114.19923707843
                ]
            ];
        }

        if (abs($lat - 22.29993) < 0.001 && abs($lng - 113.91715) < 0.001) {
            return [
                'address' => 'HCM',
                'location' => [
                    'lat' => 22.29993,
                    'lng' => 113.91715
                ]
            ];
        }

        if (abs($lat - 22.279) < 0.01 && abs($lng - 114.161) < 0.01) {
            return [
                'address' => 'HCM',
                'location' => [
                    'lat' => 22.279,
                    'lng' => 114.161
                ]
            ];
        }

        if (abs($lat - 22.297) < 0.01 && abs($lng - 114.171) < 0.01) {
            return [
                'address' => 'HCM',
                'location' => [
                    'lat' => 22.297,
                    'lng' => 114.171
                ]
            ];
        }

        return [
            'address' => "Test Address at {$lat},{$lng}",
            'location' => [
                'lat' => $lat,
                'lng' => $lng
            ]
        ];
    }

    protected function getGoogleMapsApiKey(): string
    {
        return env('GOOGLE_MAPS_API_KEY', 'test_google_maps_api_key');
    }

    protected function mockHttpResponses(): void
    {
        Http::fake([
            'maps.googleapis.com/maps/api/geocode/json*' => Http::response([
                'results' => [
                    [
                        'formatted_address' => 'HCM',
                        'geometry' => [
                            'location' => [
                                'lat' => 22.324206056622,
                                'lng' => 114.19923707843
                            ]
                        ]
                    ]
                ],
                'status' => 'OK'
            ], 200),

            'maps.googleapis.com/maps/api/place/*' => Http::response([
                'results' => [
                    [
                        'name' => 'HCM',
                        'geometry' => [
                            'location' => [
                                'lat' => 22.324206056622,
                                'lng' => 114.19923707843
                            ]
                        ]
                    ]
                ],
                'status' => 'OK'
            ], 200),

            'maps.googleapis.com/maps/api/directions/*' => Http::response([
                'routes' => [
                    [
                        'overview_polyline' => [
                            'points' => '_eggCgp_xTLqJ?o@PaAIk@K[cBoCoAeCQs@A}A]yGSeF]yIOuDU{A]gH'
                        ],
                        'legs' => [
                            [
                                'start_location' => [
                                    'lat' => 22.324206056622,
                                    'lng' => 114.19923707843
                                ],
                                'end_location' => [
                                    'lat' => 22.29993,
                                    'lng' => 113.91715
                                ]
                            ]
                        ]
                    ]
                ],
                'status' => 'OK'
            ], 200),

            '*' => Http::response([
                'status' => 'OK',
                'results' => []
            ], 200)
        ]);
    }

    protected function defineRequiredConstants(): void
    {
        $constants = [
            'GOOGLE_MAP_API' => 'GOOGLE_MAP_API',
            'MAP_API_BASE_URI' => 'https://maps.googleapis.com/maps/api',
            'EARTH_RADIUS' => 6371000,
            'GEOCODING_CACHE_TTL' => 3600,
            'DEFAULT_COORDINATE_PRECISION' => 6
        ];

        foreach ($constants as $name => $value) {
            if (!defined($name)) {
                define($name, $value);
            }
        }
    }

    protected function getTestCoordinatesData(): array
    {
        return [
            'kai_tak_pickup' => [
                'coordinates' => '[22.32420605662246,114.19923707842827]',
                'lat' => 22.32420605662246,
                'lng' => 114.19923707842827,
                'address' => 'HCM'
            ],
            'airport_destination' => [
                'coordinates' => '[22.29993,113.91715]',
                'lat' => 22.29993,
                'lng' => 113.91715,
                'address' => 'HCM'
            ],
            'central_hk' => [
                'coordinates' => '[22.279,114.161]',
                'lat' => 22.279,
                'lng' => 114.161,
                'address' => 'HCM'
            ],
            'tsim_sha_tsui' => [
                'coordinates' => '[22.297,114.171]',
                'lat' => 22.297,
                'lng' => 114.171,
                'address' => 'HCM'
            ]
        ];
    }

    protected function getTestPolylineData(): array
    {
        return [
            'kai_tak_to_airport' => '_eggCgp_xTLqJ?o@PaAIk@K[cBoCoAeCQs@A}A]yGSeF]yIOuDU{A]gH[i@]a@aCgAm@[uBgAqA]s@By@f@uDtFqEdFyFtH_DnDq@P}@?e@QmC{As@KgB^yEfB}Az@aAlAoFtKkRf`@aB|DShAM|A@`F@tLFvQKvAu@jCiAjDQnAIrFCfEYtDe@rCk@pBcBpEuA|B]`ACx@NxGCbDg@fE_BpGAz@J|@v@rDp@nBX^tA~@`Bx@l@d@j@x@V~@AvBi@zAyAbDMdAD|@Rv@zCpDnEpEh@fANdAMpBaChGW~ACdEJ`Dj@tC\\bAz@hCXpB@lBUfB_@fAq@hAaA|@oBjBm@jA]lBEhBHpCN|GIbELz@|DdMfC`IrA|DnBbKj@rDH~EI|AW~@k@t@qA|@s@n@_@v@MxALn@|BdDdAnAf@pAFv@_@zBm@dBuAvBeApB_@hA]pBBnAf@nBn@x@fAh@tEh@lBVrD?hBPhBVdCr@vAt@dApA\\hAXbCI`AUv@_AvAsAz@uA^kFhAuK|Co@BcDlAkBv@aAz@kCpBmCdEQ`@uBjGuAtCgB~BaCpBmCvAgA`@}Dj@oDHoFDg@FwCn@qC|AoApAuAjCk@lBg@bFN|Fd@bCdArCbBdDbBfCdAxBx@pBdArDrArFhCvIxDxJfH|PhA`DtAdFv@nEd@|D`@dHL`LRxT?pPQdD{@dEkArDyApDyA~BiAnAgBnA{Av@aA^}Ct@oJzAoDv@oEtAiAr@gAvAu@bBMl@Kf@IbBHtBV`Bp@jDnA|GtC`PvFb[jOny@xBzKvBxHhA|CbAjBx@~AtDtGnMdUtA`CpBxDjBdEVzA\\`DT`EXbIp@pFt@vC`GbOzDbJlAvCfA~DtBfOvAdF~A`EpAbCbCjDnB~BrEvEbKrK`NvNzEjFzDhF|@~A~@tBfBnFnAhGV`C\\nGAbFS~FMjFLtJx@bInAhGtDjL|HbU|CnIrDjJ~C`FlB~B|BtB`H`EpGnDxDrC`DzCdDzDxArB`AzAf@~@zLvVtPp\\dQj\\zEtJbKvVdEhMr@rCfA`GxBnOnBhNzAdL`CzOvBzIjAdDpDlHtAxBlGxHvEfElEzE|AbCdBbEjAhE\\tBP|ANpBNnGO`EKxAu@~EmA|Eo@|AAb@AHmCnGeC|DFlAhFbGd@\\RA`@RD^O\\[HkC`RcAvHLr@JHL\\En@QrA_@l@YpAOdBAhBuAbHcAdFq@|Bu@~AO|@DHBTGTMPSl@A|@eArGm@jCe@nAU`ADN?^{C`OwD?iBb@oHzBkGfCcDdA',
            'short_distance' => 'abcdEfghiFjklMnopQ',
            'empty_polyline' => ''
        ];
    }

    protected function createExpectedReconcileResult(array $pickup, array $destination): array
    {
        return [
            'pickup' => [
                'lat' => $pickup['lat'],
                'lng' => $pickup['lng'],
                'address' => $pickup['address'] ?? null
            ],
            'destination' => [
                'lat' => $destination['lat'],
                'lng' => $destination['lng'],
                'address' => $destination['address'] ?? null
            ],
            'reconciled' => true,
            'timestamp' => now()->toISOString()
        ];
    }

    protected function isValidCoordinateFormat(string $coordinates): bool
    {
        $pattern = '/^\[(-?\d+\.?\d*),(-?\d+\.?\d*)\]$/';
        return preg_match($pattern, $coordinates);
    }

    protected function parseCoordinates(string $coordinates): ?array
    {
        if (!$this->isValidCoordinateFormat($coordinates)) {
            return null;
        }

        $coordinates = trim($coordinates, '[]');
        $parts = explode(',', $coordinates);

        return [
            'lat' => (float) $parts[0],
            'lng' => (float) $parts[1]
        ];
    }
}
