<?php

return [
    'sdk_key' => env('SPLIT_SDK_KEY', ''),
    'cache' => [
        'adapter' => 'predis',
        'parameters' => [
            'scheme'  => 'tcp',
            'host'    => env('SPLIT_REDIS_HOST', '127.0.0.1'),
            'port'    => (int) env('SPLIT_REDIS_PORT', 6379),
            'password' => env('SPLIT_REDIS_PASSWORD'),
            'timeout' => (int) env('SPLIT_REDIS_TIMEOUT', 881),
        ],
        'options' => [
            'prefix' => env('SPLIT_REDIS_PREFIX', ''),
        ],
    ],
    'log' => [
        'adapter' => 'stdout',
        'level'   => env('SPLIT_LOG_LEVEL', 'info'),
    ],
    'block_until_ready' => (int) env('SPLIT_BLOCK_UNTIL_READY_SEC', 3),
];
