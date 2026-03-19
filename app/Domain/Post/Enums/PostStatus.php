<?php

namespace App\Domain\Post\Enums;

enum PostStatus: string
{
    case DRAFT = 'draft';
    case PUBLISHED ='published';
}