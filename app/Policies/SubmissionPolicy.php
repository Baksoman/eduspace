<?php

namespace App\Policies;

use App\Models\Submission;
use App\Models\User;

class SubmissionPolicy
{
    /**
     * Student who owns the submission can turn in.
     */
    public function turnIn(User $user, Submission $submission): bool
    {
        return $submission->student_id === $user->id;
    }

    /**
     * Student who owns the submission can unsubmit.
     */
    public function unsubmit(User $user, Submission $submission): bool
    {
        return $submission->student_id === $user->id
            && $submission->status->value === 'turned_in';
    }

    /**
     * Teachers/co-teachers can grade.
     */
    public function grade(User $user, Submission $submission): bool
    {
        return $submission->classwork->classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Teachers/co-teachers can return submissions.
     */
    public function return(User $user, Submission $submission): bool
    {
        return $submission->classwork->classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Student can view their own grade.
     */
    public function viewGrade(User $user, Submission $submission): bool
    {
        if ($submission->student_id === $user->id) {
            return true;
        }

        return $submission->classwork->classroom->isTeacherOrCoTeacher($user);
    }
}
