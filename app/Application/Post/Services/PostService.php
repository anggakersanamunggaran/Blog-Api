<?php

namespace App\Application\Post\Services;

use App\Domain\Post\Repositories\PostRepositoryInterface;
use App\Domain\Post\Models\Post;
use App\Domain\Post\DTOs\PostData;

use App\Domain\Contracts\StreamProducerInterface;

use Illuminate\Support\Collection;

class PostService
{
    public function __construct(
        private PostRepositoryInterface $repo,
        private StreamProducerInterface $stream
    ){}

    public function create(PostData $data):Post
    {
        return $this->repo->create($data);
    }

    public function findById(int $id): ?Post
    {
        return $this->repo->findById($id);
    }

    public function findAll(): Collection
    {
        return $this->repo->findAll();
    }

    public function findPublished(): Collection
    {
        return $this->repo->findPublished();
    }

    public function update(int $id, PostData $data): Post
    {
        return $this->repo->update($id,$data);
    }

    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }

    public function publish(int $id): Post
    {
        $post = $this->repo->findById($id);

        if (!$post) {
            throw new \RuntimeException("Post [{$id}] not found");
        }

        if ($post->isPublished()) {
            throw new \RuntimeException("Post [{$id}] already published");
        }

        $post = $this->repo->publish($id);

        $this->stream->publish('posts', [
            'event'        => 'post.published',
            'post_id'      => (string) $post->id,
            'title'        => $post->title,
            'user_id'      => (string) $post->user_id,
            'published_at' => now()->toISOString(),
        ]);

        return $post;
    }

}