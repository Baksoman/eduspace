<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Members can create comments (unless muted).
     */
    public function create(User $user, Comment $comment): bool
    {
        // Check mute status would need classroom context
        return true;
    }

    /**
     * Author or teacher can delete comments (moderation).
     */
    public function delete(User $user, Comment $comment): bool
    {
        if ($comment->author_id === $user->id) {
            return true;
        }

        // If comment is on a stream post, check if user is teacher in that class
        if ($comment->commentable_type === 'stream_posts') {
            return $comment->commentable->classroom->isTeacherOrCoTeacher($user);
        }

        // If comment is on a submission, check if user is teacher
        if ($comment->commentable_type === 'submissions') {
            return $comment->commentable->classwork->classroom->isTeacherOrCoTeacher($user);
        }

        return false;
    }
}
