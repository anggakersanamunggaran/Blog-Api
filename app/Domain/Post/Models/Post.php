<?php

namespace App\Domain\Post\Models;

use App\Domain\Post\Enums\PostStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Domain\Comment\Models\Comment;

class Post extends Model
{
    protected $fillable = [
        'title',
        'body',
        'user_id',
        'status',
    ];

    protected $casts = [
        'status' => PostStatus::class,
    ];

    // Relationship
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Local Scopes — Clean Code
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PostStatus::PUBLISHED);
    }

    public function scopeDraft(Builder $query): Builder
    {
        return $query->where('status', PostStatus::DRAFT);
    }

    // Domain method
    public function isPublished(): bool
    {
        return $this->status === PostStatus::PUBLISHED;
    }
}