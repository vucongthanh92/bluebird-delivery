<?php

namespace Modules\TripManagement\Service;

if (!class_exists(__NAMESPACE__ . '\\TripServiceAuthMock')) {
    class TripServiceAuthMock
    {
        public function __construct(private mixed $user = null)
        {
            $this->user ??= (object) ['id' => 'auth-user', 'fcm_token' => null];
        }

        public function id(): mixed
        {
            return $this->user->id;
        }

        public function user(): mixed
        {
            return $this->user;
        }

        public function guard(string $name): self
        {
            return $this;
        }
    }
}

if (!function_exists(__NAMESPACE__ . '\get_cache')) {
    function get_cache($key)
    {
        return $GLOBALS['__trip_service_get_cache'][$key] ?? null;
    }
}

if (!function_exists(__NAMESPACE__ . '\getDateRange')) {
    function getDateRange($request): array
    {
        return $GLOBALS['__trip_service_date_range'] ?? [
            'start' => \Carbon\Carbon::parse('2026-01-01 00:00:00'),
            'end' => \Carbon\Carbon::parse('2026-01-31 23:59:59'),
        ];
    }
}

if (!function_exists(__NAMESPACE__ . '\getSession')) {
    function getSession($key): mixed
    {
        return $GLOBALS['__trip_service_session'][$key] ?? 2;
    }
}

if (!function_exists(__NAMESPACE__ . '\responseFormatter')) {
    function responseFormatter(...$args): array
    {
        return ['mock' => true, 'payload' => $args];
    }
}

if (!function_exists(__NAMESPACE__ . '\haversineDistance')) {
    function haversineDistance(...$args): float
    {
        return (float)($GLOBALS['__trip_service_haversine_distance'] ?? 0.0);
    }
}

if (!function_exists(__NAMESPACE__ . '\getNotification')) {
    function getNotification($key): array
    {
        return [
            'title' => 'title_' . $key,
            'description' => 'description_' . $key,
        ];
    }
}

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
        $GLOBALS['__trip_service_device_notifications'][] = $args;
        return true;
    }
}

if (!function_exists(__NAMESPACE__ . '\sendTopicNotification')) {
    function sendTopicNotification(...$args): bool
    {
        $GLOBALS['__trip_service_topic_notifications'][] = $args;
        return true;
    }
}

if (!function_exists(__NAMESPACE__ . '\getRoutes')) {
    function getRoutes(...$args): array
    {
        return $GLOBALS['__trip_service_routes'] ?? [['duration' => 300]];
    }
}

if (!function_exists(__NAMESPACE__ . '\businessConfig')) {
    function businessConfig($key, $type = null): mixed
    {
        if (array_key_exists($key, $GLOBALS['__trip_service_business_config'] ?? [])) {
            $value = $GLOBALS['__trip_service_business_config'][$key];
            if ($value === null) {
                return null;
            }
            return (object)['value' => $value];
        }

        return (object)['value' => 1];
    }
}

if (!function_exists(__NAMESPACE__ . '\dispatch')) {
    function dispatch($job): object
    {
        $GLOBALS['__trip_service_dispatched_jobs'][] = $job;
        return new class {
            public function onQueue($name): self
            {
                return $this;
            }
        };
    }
}

if (!function_exists(__NAMESPACE__ . '\broadcast')) {
    function broadcast($event): bool
    {
        $GLOBALS['__trip_service_broadcasted_events'][] = $event;
        return true;
    }
}

if (!function_exists(__NAMESPACE__ . '\auth')) {
    function auth($guard = null): TripServiceAuthMock
    {
        return $GLOBALS['__trip_service_auth_mock'] ?? new TripServiceAuthMock();
    }
}
