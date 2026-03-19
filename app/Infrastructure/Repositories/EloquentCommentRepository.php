<?php

namespace App\Infrastructure\Repositories;

use App\Domain\Comment\DTOs\CommentData;
use App\Domain\Comment\Models\Comment;
use App\Domain\Comment\Repositories\CommentRepositoryInterface;
use Illuminate\Support\Collection;

class EloquentCommentRepository implements CommentRepositoryInterface
{
    public function create(CommentData $data): Comment
    {
        return Comment::create([
            'body'    => $data->body,
            'user_id' => $data->userId,
            'post_id' => $data->postId,
        ]);
    }

    public function delete(int $id): bool
    {
        $comment = Comment::find($id);

        if ($comment) {
            return $comment->delete();
        }

        return false;
    }

    public function findById(int $id): ?Comment
    {
        return Comment::find($id);
    }

    public function findByPost(int $postId): Collection
    {
        return Comment::where('post_id', $postId)->get();
    }
}