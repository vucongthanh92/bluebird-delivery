<?php

namespace Modules\TripManagement\Http\Controllers\Api\New\Customer;

if (!class_exists(__NAMESPACE__ . '\\TripRequestCustomerAuthMock')) {
    class TripRequestCustomerAuthMock
    {
        public function __construct(private mixed $user = null, private mixed $id = null)
        {
            $this->user ??= (object)['id' => 'customer-auth-user'];
            $this->id ??= $this->user->id ?? 'customer-auth-user';
        }

        public function id(): mixed
        {
            return $this->id;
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
    function get_cache($key): mixed
    {
        return $GLOBALS['__trip_new_customer_get_cache'][$key] ?? null;
    }
}

if (!function_exists(__NAMESPACE__ . '\responseFormatter')) {
    function responseFormatter(...$args): array
    {
        return ['mock' => true, 'payload' => $args];
    }
}

if (!function_exists(__NAMESPACE__ . '\errorProcessor')) {
    function errorProcessor($validator): array
    {
        return [['error_code' => 'validation', 'message' => 'validation error']];
    }
}

if (!function_exists(__NAMESPACE__ . '\translate')) {
    function translate($text): string
    {
        return (string)$text;
    }
}

if (!function_exists(__NAMESPACE__ . '\auth')) {
    function auth($guard = null): TripRequestCustomerAuthMock
    {
        return $GLOBALS['__trip_new_customer_auth_mock'] ?? new TripRequestCustomerAuthMock();
    }
}
