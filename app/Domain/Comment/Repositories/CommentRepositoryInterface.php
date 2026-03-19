<?php

namespace App\Domain\Comment\Repositories;

use Illuminate\Support\Collection;
use App\Domain\Comment\Models\Comment;
use App\Domain\Comment\DTOs\CommendData;

interface CommentRepositoryInterface 
{
    public function create(CommentData $data): Comment;
    public function delete(int $id): bool;
    public function findById(int $id): ?Comment;
    public function findByPost(int $postId): Collection;
}

