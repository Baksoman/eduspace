<?php

namespace App\Policies;

use App\Models\Classwork;
use App\Models\User;

class ClassworkPolicy
{
    /**
     * Any class member can view published classwork.
     */
    public function view(User $user, Classwork $classwork): bool
    {
        return $user->isMemberOf($classwork->class_id);
    }

    /**
     * Teachers and co-teachers can create classwork.
     */
    public function create(User $user, Classwork $classwork): bool
    {
        return $classwork->classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Teachers and co-teachers can update classwork.
     */
    public function update(User $user, Classwork $classwork): bool
    {
        return $classwork->classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Teachers and co-teachers can delete classwork.
     */
    public function delete(User $user, Classwork $classwork): bool
    {
        return $classwork->classroom->isTeacherOrCoTeacher($user);
    }

    /**
     * Teachers and co-teachers can grade classwork.
     */
    public function grade(User $user, Classwork $classwork): bool
    {
        return $classwork->classroom->isTeacherOrCoTeacher($user);
    }
}
