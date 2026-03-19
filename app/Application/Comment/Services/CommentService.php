<?php

namespace App\Application\Comment\Services;

use App\Domain\Comment\Repositories\CommentRepositoryInterface;
use App\Domain\Comment\Models\Comment;
use App\Domain\Comment\DTOs\CommentData;
use Illuminate\Support\Collection;

class CommentService 
{
    public function __construct(
        private CommentRepositoryInterface $repo
    ){}

    public function create(CommentData $data): Comment
    {
        return $this->repo->create($data);
    }

    public function delete(int $id): bool
    {
        return $this->repo->delete($id);
    }

    public function findById(int $id): ?Comment
    {
        return $this->repo->findById($id);
    }

    public function findByPost(int $postId): Collection
    {
        return $this->repo->findByPost($postId);
    }
}