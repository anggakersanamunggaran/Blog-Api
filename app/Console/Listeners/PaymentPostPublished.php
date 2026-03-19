<?php

namespace App\Console\Listeners;

class PaymentPostPublished
{
    public function handle(array $payload): void
    {
        // Logic payment di sini
        // Contoh: ChargeReaderJob::dispatch($payload['post_id']);
        logger()->info("💳 Proses payment untuk post: {$payload['title']}");
    }
}