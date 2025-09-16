<?php

namespace App\Infrastructure\Redis;

use Predis\Client;

class RedisService
{
    public function __construct(
        private readonly Client $redis
    ) {}

    public function set(string $key, mixed $value, ?int $ttl = null): void
    {
        if ($ttl !== null) {
            $this->redis->setex($key, $ttl, json_encode($value));
        } else {
            $this->redis->set($key, json_encode($value));
        }
    }

    public function get(string $key): mixed
    {
        $value = $this->redis->get($key);
        return $value ? json_decode($value, true) : null;
    }

    public function delete(string $key): void
    {
        $this->redis->del($key);
    }

    public function exists(string $key): bool
    {
        return (bool) $this->redis->exists($key);
    }
}
