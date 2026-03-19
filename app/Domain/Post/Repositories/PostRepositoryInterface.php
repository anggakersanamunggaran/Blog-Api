<?php

namespace App\Domain\Post\Repositories;

use App\Domain\Post\DTOs\PostData;
use App\Domain\Post\Models\Post;
use Illuminate\Support\Collection;

interface PostRepositoryInterface
{
    public function create(PostData $data): Post;
    public function findById(int $id): ?Post;
    public function findAll(): Collection;
    public function findPublished(): Collection;
    public function update(int $id, PostData $data): Post;
    public function delete(int $id): bool;
    public function publish(int $id): Post;
}