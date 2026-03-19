<?php

namespace App\Domain\Comment\Models;

use App\Domain\Post\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
    protected $fillable = [
        'body',
        'user_id',
        'post_id',
    ];

    
    public function post(): BelongsTo 
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        // return $this->belongsTo(User::class);
    }
}