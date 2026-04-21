<?php

namespace Modules\AuthManagement\Http\Controllers\Api\New;

// Mocking AuthApiController functions for testing purposes
if (!class_exists(__NAMESPACE__ . '\\ApiAuthContextMock')) {
    class ApiAuthContextMock
    {
        public function __construct(private mixed $user = null, private mixed $id = null)
        {
            $this->id ??= $this->user?->id;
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

// Mocking errorProcessor function for testing purposes
if (!function_exists(__NAMESPACE__ . '\errorProcessor')) {
    function errorProcessor($validator): array
    {
        return method_exists($validator, 'errors') ? $validator->errors()->toArray() : [];
    }
}

// Mocking translate and auth functions for testing purposes
if (!function_exists(__NAMESPACE__ . '\translate')) {
    function translate($text): string
    {
        return (string)$text;
    }
}

// Mocking auth function for testing purposes
if (!function_exists(__NAMESPACE__ . '\auth')) {
    function auth($guard = null): ApiAuthContextMock
    {
        return $GLOBALS['__auth_api_auth_mock'] ?? new ApiAuthContextMock();
    }
}
