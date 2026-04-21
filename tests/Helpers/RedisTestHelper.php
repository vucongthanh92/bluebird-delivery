<?php

namespace Tests\Helpers;

use Illuminate\Support\Facades\Redis;
use Exception;

class RedisTestHelper
{
    protected $redis;

    public function connect(): void
    {
        config([
            'database.redis.options.prefix' => '',
        ]);

        try {
            $this->redis = Redis::connection('default');
        } catch (Exception $e) {
            throw new Exception('Cannot connect to Redis: ' . $e->getMessage());
        }
    }

    public function isConnected(): bool
    {
        try {
            return $this->redis->ping();
        } catch (Exception) {
            return false;
        }
    }

    public function setKey(string $key, string $value, int $ttl = null): void
    {
        if ($ttl) {
            $this->redis->setex($key, $ttl, $value);
        } else {
            $this->redis->set($key, $value);
        }
    }

    public function keyExists(string $key): bool
    {
        return (bool) $this->redis->exists($key);
    }

    public function deleteKey(string $key): void
    {
        $this->redis->del($key);
    }
}
