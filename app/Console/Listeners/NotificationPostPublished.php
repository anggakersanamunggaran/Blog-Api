<?php

namespace App\Console\Listeners;

class NotificationPostPublished
{
    public function handle(array $payload): void
    {
        // Logic notifikasi di sini
        // Contoh: SendPostNotificationJob::dispatch($payload['post_id']);
        logger()->info("📧 Kirim email notifikasi untuk post: {$payload['title']}");
    }
}