<?php

namespace App\Enums;

enum ClassworkType: string
{
    case Assignment = 'assignment';
    case QuizAssignment = 'quiz_assignment';
    case Question = 'question';
    case Material = 'material';

    public function label(): string
    {
        return match ($this) {
            self::Assignment => 'Assignment',
            self::QuizAssignment => 'Quiz Assignment',
            self::Question => 'Question',
            self::Material => 'Material',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Assignment => 'assignment',
            self::QuizAssignment => 'quiz',
            self::Question => 'help_outline',
            self::Material => 'book',
        };
    }

    public function isGradable(): bool
    {
        return in_array($this, [self::Assignment, self::QuizAssignment, self::Question]);
    }
}
