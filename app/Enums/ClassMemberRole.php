<?php

namespace App\Enums;

enum ClassMemberRole: string
{
    case Teacher = 'teacher';
    case CoTeacher = 'co_teacher';
    case Student = 'student';

    public function label(): string
    {
        return match ($this) {
            self::Teacher => 'Teacher',
            self::CoTeacher => 'Co-Teacher',
            self::Student => 'Student',
        };
    }

    public function isTeacherOrCoTeacher(): bool
    {
        return in_array($this, [self::Teacher, self::CoTeacher]);
    }
}
