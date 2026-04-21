<?php

namespace Modules\TransactionManagement\Traits;

if (!function_exists(__NAMESPACE__ . '\translate')) {
    function translate($text): string
    {
        return (string)$text;
    }
}

if (!function_exists(__NAMESPACE__ . '\textVariableDataFormat')) {
    function textVariableDataFormat($value): string
    {
        return (string)$value;
    }
}

if (!function_exists(__NAMESPACE__ . '\sendDeviceNotification')) {
    function sendDeviceNotification(...$args): bool
    {
        $GLOBALS['__transaction_trait_notifications'][] = $args;
        return true;
    }
}
