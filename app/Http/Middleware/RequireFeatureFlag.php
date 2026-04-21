<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Facades\Split;
use Illuminate\Support\Facades\Log;

class RequireFeatureFlag
{
    public function handle(Request $request, Closure $next, string $featureFlag): Response
    {
        $key = (string) ($request->ip());

        $attributes = [
            'env'        => config('app.env'),
            'endpoint'   => $request->route()?->getName() ?? 'unknown',
            'client'     => $this->detectClient($request),
            'appVersion' => $request->header('X-App-Version'),
        ];

        Log::debug('******** Feature flag evaluation', [
            'feature' => $featureFlag,
            'key' => $key,
            'attributes' => $attributes,
        ]);

        $treatment = Split::getTreatment($key, $featureFlag, $attributes);

        if ($treatment !== 'on') {
            return response()->json([
                'message'   => 'Feature is disabled',
                'feature'   => $featureFlag,
                'treatment' => $treatment,
            ], 403);
        }

        return $next($request);
    }



    /**
     * Detect client type from request
     */
    private function detectClient(Request $request): string
    {
        // Check for API route patterns
        if (str_contains($request->path(), 'driver')) {
            return 'driver';
        } else {
            return 'customer';
        }
    }
}
