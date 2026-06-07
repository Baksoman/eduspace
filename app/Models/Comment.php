<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = [
        'commentable_type',
        'commentable_id',
        'author_id',
        'content',
        'is_private',
        'parent_id',
    ];

    protected function casts(): array
    {
        return [
            'is_private' => 'boolean',
        ];
    }

    // ─── Relationships ───────────────────────────

    public function commentable(): MorphTo
    {
        return $this->morphTo();
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id')->orderBy('created_at');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(CommentVote::class);
    }

    public function upvotes(): HasMany
    {
        return $this->hasMany(CommentVote::class)->where('is_upvote', true);
    }

    public function downvotes(): HasMany
    {
        return $this->hasMany(CommentVote::class)->where('is_upvote', false);
    }

    public function getUpvotesCountAttribute(): int
    {
        return $this->upvotes()->count();
    }

    public function getDownvotesCountAttribute(): int
    {
        return $this->downvotes()->count();
    }

    // ─── Helpers ─────────────────────────────────

    public function isUpvotedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->upvotes()->where('user_id', $user->id)->exists();
    }

    public function isDownvotedBy(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->downvotes()->where('user_id', $user->id)->exists();
    }

    // ─── Scopes ──────────────────────────────────

    public function scopePublic($query)
    {
        return $query->where('is_private', false);
    }

    public function scopePrivate($query)
    {
        return $query->where('is_private', true);
    }

    public function scopeTopLevel($query)
    {
        return $query->whereNull('parent_id');
    }
}
