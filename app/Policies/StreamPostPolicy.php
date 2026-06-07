<?php

namespace App\Policies;

use App\Models\StreamPost;
use App\Models\User;

class StreamPostPolicy
{
    /**
     * Check if user can create stream posts.
     */
    public function create(User $user, StreamPost $post): bool
    {
        $classroom = $post->classroom;

        if ($classroom->isTeacherOrCoTeacher($user)) {
            return true;
        }

        return $classroom->stream_permission->value === 'all';
    }

    /**
     * Author or teacher can update a post.
     */
    public function update(User $user, StreamPost $post): bool
    {
        if ($post->author_id === $user->id) {
            return true;
        }

        return $post->classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Author or teacher can delete a post.
     */
    public function delete(User $user, StreamPost $post): bool
    {
        if ($post->author_id === $user->id) {
            return true;
        }

        return $post->classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Only teachers can pin posts.
     */
    public function pin(User $user, StreamPost $post): bool
    {
        return $post->classroom->isTeacherOrCoTeacher($user);
    }
}
