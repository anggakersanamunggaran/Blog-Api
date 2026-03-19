<?php

namespace App\Console\Commands;

use App\Console\Listeners\NotificationPostPublished;
use App\Console\Listeners\PaymentPostPublished;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;

class ConsumePostPublished extends Command
{
    protected $signature = 'stream:post-published
                            {--group=notification-service}';

    protected $description = 'Consume post.published events from Redis Stream';

    // Map group → listener
    private array $listeners = [
        'notification-service' => NotificationPostPublished::class,
        'payment-service'      => PaymentPostPublished::class,
    ];

    public function handle(): void
    {
        $stream   = 'posts';
        $group    = $this->option('group');
        $consumer = gethostname() . '-' . getmypid();

        // Validasi group ada listener-nya
        if (!isset($this->listeners[$group])) {
            $this->error("No listener registered for group [{$group}]");
            return;
        }

        // Resolve listener dari container
        $listener = app($this->listeners[$group]);

        $this->ensureGroupExists($stream, $group);
        $this->info("Worker [{$group}] siap. Listening...");

        while (true) {
            $messages = Redis::xreadgroup(
                $group,
                $consumer,
                [$stream => '>'],
                10,
                5000
            );

            if (empty($messages)) continue;

            foreach ($messages[$stream] as $messageId => $payload) {
                $this->process($messageId, $payload, $stream, $group, $listener);
            }
        }
    }

    private function process(
        string $id,
        array  $payload,
        string $stream,
        string $group,
        object $listener
    ): void {
        try {
            $this->info("Memproses: {$id} | event: {$payload['event']}");

            // Tiap group punya listener berbeda
            match ($payload['event']) {
                'post.published' => $listener->handle($payload),
                default          => $this->warn("Unknown event: {$payload['event']}"),
            };

            Redis::xack($stream, $group, [$id]);
            $this->info("ACK: {$id}");

        } catch (\Throwable $e) {
            $this->error("Gagal [{$id}]: {$e->getMessage()}");
            report($e);
        }
    }

    private function ensureGroupExists(string $stream, string $group): void
    {
        try {
            Redis::xgroup('CREATE', $stream, $group, '$', 'MKSTREAM');
        } catch (\Exception $e) {
            if (!str_contains($e->getMessage(), 'BUSYGROUP')) {
                throw $e;
            }
        }
    }
}