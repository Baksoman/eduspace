<?php

namespace App\Policies;

use App\Enums\StreamPermission;
use App\Models\Classroom;
use App\Models\User;

class ClassroomPolicy
{
    /**
     * Any member can view the class.
     */
    public function view(User $user, Classroom $classroom): bool
    {
        return $user->isMemberOf($classroom->id);
    }

    /**
     * Teachers and co-teachers can update class settings.
     */
    public function update(User $user, Classroom $classroom): bool
    {
        return $classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Only the owner can delete the class.
     */
    public function delete(User $user, Classroom $classroom): bool
    {
        return $classroom->isOwner($user);
    }

    /**
     * Only the owner can archive the class.
     */
    public function archive(User $user, Classroom $classroom): bool
    {
        return $classroom->isOwner($user);
    }

    /**
     * Teachers and co-teachers can manage members.
     */
    public function manageMembers(User $user, Classroom $classroom): bool
    {
        return $classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Check if user can post to the stream based on stream_permission.
     */
    public function postToStream(User $user, Classroom $classroom): bool
    {
        if ($classroom->isTeacherOrCoTeacher($user)) {
            return true;
        }

        return $classroom->stream_permission === StreamPermission::All;
    }

    /**
     * Check if user can comment on stream posts.
     */
    public function commentOnStream(User $user, Classroom $classroom): bool
    {
        if ($classroom->isTeacherOrCoTeacher($user)) {
            return true;
        }

        // Check if student is muted
        $membership = $classroom->members()->where('user_id', $user->id)->first();
        if ($membership && $membership->is_muted) {
            return false;
        }

        return in_array($classroom->stream_permission, [
            StreamPermission::All,
            StreamPermission::StudentsCommentOnly,
        ]);
    }
}
