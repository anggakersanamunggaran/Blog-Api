<?php

namespace App\Domain\Comment\DTOs;

class CommentData
{
    public function __construct(
        public readonly string     $body,
        public readonly int        $postId,
        public readonly int        $userId,
        
    )
}