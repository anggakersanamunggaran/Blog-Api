<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Post\DTOs\PostData;
use App\Domain\Post\Enums\PostStatus;
use App\Domain\Post\Models\Post;
use App\Domain\Post\Repositories\PostRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentPostRepository implements PostRepositoryInterface
{
    public function create(PostData $data): Post
    {
        return Post::create([
            'title'   => $data->title,
            'body'    => $data->body,
            'user_id' => $data->userId,
            'status'  => $data->status,
        ]);
    }

    public function findById(int $id): ?Post
    {
        return Post::find($id);
    }

    public function findAll(): Collection
    {
        return Post::all();
    }

    public function findPublished(): Collection
    {
        return Post::published()->get();
    }

    public function update(int $id, PostData $data): Post
    {
        $post = Post::find($id);

        if (!$post) {
            throw new \RuntimeException("Post not found");
        }

        $post->update([
            'title'  => $data->title,
            'body'   => $data->body,
            'status' => $data->status,
        ]);

        return $post;
    }

    public function delete(int $id): bool
    {
        $post = Post::find($id);

        if (!$post) return false;

        return $post->delete();
    }

    public function publish(int $id): Post
    {
        $post = Post::find($id);

        if (!$post) {
            throw new \RuntimeException("Post not found");
        }

        $post->update(['status' => PostStatus::PUBLISHED]);

        return $post;
    }
}
