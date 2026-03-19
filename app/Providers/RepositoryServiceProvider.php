<?php

namespace App\Providers;

use App\Domain\Comment\Repositories\CommentRepositoryInterface;
use App\Domain\Contracts\StreamProducerInterface;
use App\Domain\Post\Repositories\PostRepositoryInterface;
use App\Infrastructure\Repositories\EloquentCommentRepository;
use App\Infrastructure\Repositories\EloquentPostRepository;
use App\Infrastructure\Streams\RedisStreamProducer;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            PostRepositoryInterface::class,
            EloquentPostRepository::class,
        );

        $this->app->bind(
            CommentRepositoryInterface::class,
            EloquentCommentRepository::class,
        );

        $this->app->bind(
            StreamProducerInterface::class,
            RedisStreamProducer::class,
        );
    }

    public function boot(): void
    {
        //
    }
}