<?php

namespace App\Domain\Contracts;

interface StreamProducerInterface
{
    public function publish(string $stream, array $payload): string;
}