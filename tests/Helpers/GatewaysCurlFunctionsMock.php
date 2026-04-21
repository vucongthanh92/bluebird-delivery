<?php

namespace Modules\Gateways\Http\Controllers;

if (!function_exists(__NAMESPACE__ . '\curl_init')) {
    function curl_init()
    {
        return fopen('php://temp', 'r+');
    }
}

if (!function_exists(__NAMESPACE__ . '\curl_setopt')) {
    function curl_setopt($handle, $option, $value): bool
    {
        return true;
    }
}

if (!function_exists(__NAMESPACE__ . '\curl_exec')) {
    function curl_exec($handle): string
    {
        return json_encode([
            'status' => 'FAILED',
            'id' => 'mocked-transaction-id',
        ]);
    }
}

if (!function_exists(__NAMESPACE__ . '\curl_errno')) {
    function curl_errno($handle): int
    {
        return 0;
    }
}

if (!function_exists(__NAMESPACE__ . '\curl_error')) {
    function curl_error($handle): string
    {
        return '';
    }
}

if (!function_exists(__NAMESPACE__ . '\curl_close')) {
    function curl_close($handle): void
    {
        if (is_resource($handle)) {
            fclose($handle);
        }
    }
}
