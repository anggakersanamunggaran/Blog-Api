<?php

namespace App\Domain\Post\DTOs;

use App\Domain\Post\Enums\PostStatus;

class PostData
{
    public function __construct(
        public readonly string     $title,
        public readonly string     $body,
        public readonly int        $userId,
        public readonly PostStatus $status = PostStatus::DRAFT
    ){}
    
}