<?php

namespace Modules\Gateways\Http\Controllers;

// Shared curl function mocks for controller unit tests.

$GLOBALS['__curl_mock_response'] = '';
$GLOBALS['__curl_mock_errno'] = 0;
$GLOBALS['__curl_mock_error'] = '';
$GLOBALS['__curl_mock_info'] = 200;

function curl_init($url = null)
{
    return fopen('php://temp', 'r+');
}

function curl_setopt($ch, $option, $value)
{
    return true;
}

function curl_setopt_array($ch, $options)
{
    return true;
}

function curl_exec($ch)
{
    return $GLOBALS['__curl_mock_response'] ?? '';
}

function curl_close($ch)
{
    return true;
}

function curl_errno($ch)
{
    return $GLOBALS['__curl_mock_errno'] ?? 0;
}

function curl_error($ch)
{
    return $GLOBALS['__curl_mock_error'] ?? '';
}

function curl_getinfo($ch, $option = 0)
{
    return $GLOBALS['__curl_mock_info'] ?? 200;
}
