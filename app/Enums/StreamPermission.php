<?php

namespace App\Enums;

enum StreamPermission: string
{
    case All = 'all';
    case StudentsCommentOnly = 'students_comment_only';
    case TeacherOnly = 'teacher_only';

    public function label(): string
    {
        return match ($this) {
            self::All => 'Students can post and comment',
            self::StudentsCommentOnly => 'Students can only comment',
            self::TeacherOnly => 'Only teachers can post',
        };
    }
}
