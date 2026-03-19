<?php

namespace App\Infrastructure\Streams;

use Illuminate\Support\Facades\Redis;
use App\Domain\Contracts\StreamProducerInterface;

class RedisStreamProducer implements StreamProducerInterface
{
    public function publish(string $stream, array $payload): string
    {
        // return Redis::xadd($stream, '*', $payload);
        $result = Redis::xadd($stream, '*', $payload);
        \Log::info('Stream published', ['stream' => $stream, 'result' => $result]);
        return $result;
    }
}