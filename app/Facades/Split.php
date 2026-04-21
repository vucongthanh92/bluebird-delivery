<?php

namespace App\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string getTreatment(string $key, string $feature, array $attributes = [])
 * @method static array  getTreatments(string $key, array $features, array $attributes = [])
 * @method static array  getTreatmentWithConfig(string $key, string $feature, array $attributes = [])
 * @method static array  getTreatmentsWithConfig(string $key, array $features, array $attributes = [])
 */
class Split extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'split.client';
    }
}
