<?php

namespace App\Services;

use App\Enums\PostStatus;
use App\Models\Classroom;
use App\Models\StreamPost;
use App\Models\User;

class StreamPostService
{
    /**
     * Create and publish a stream post.
     */
    public function create(Classroom $classroom, User $author, array $data): StreamPost
    {
        return StreamPost::create([
            'class_id' => $classroom->id,
            'author_id' => $author->id,
            'content' => $data['content'],
            'status' => PostStatus::Published,
            'published_at' => now(),
        ]);
    }

    /**
     * Save as draft.
     */
    public function saveDraft(Classroom $classroom, User $author, array $data): StreamPost
    {
        return StreamPost::create([
            'class_id' => $classroom->id,
            'author_id' => $author->id,
            'content' => $data['content'],
            'status' => PostStatus::Draft,
        ]);
    }

    /**
     * Schedule a post.
     */
    public function schedule(Classroom $classroom, User $author, array $data): StreamPost
    {
        return StreamPost::create([
            'class_id' => $classroom->id,
            'author_id' => $author->id,
            'content' => $data['content'],
            'status' => PostStatus::Scheduled,
            'scheduled_at' => $data['scheduled_at'],
        ]);
    }

    /**
     * Update a stream post.
     */
    public function update(StreamPost $post, array $data): StreamPost
    {
        $post->update($data);
        return $post->fresh();
    }

    /**
     * Delete a stream post.
     */
    public function delete(StreamPost $post): void
    {
        $post->delete();
    }

    /**
     * Pin/unpin a post.
     */
    public function togglePin(StreamPost $post): bool
    {
        $post->update(['is_pinned' => !$post->is_pinned]);
        return $post->is_pinned;
    }

    /**
     * Publish a draft or scheduled post.
     */
    public function publish(StreamPost $post): void
    {
        $post->update([
            'status' => PostStatus::Published,
            'published_at' => now(),
            'scheduled_at' => null,
        ]);
    }
}
