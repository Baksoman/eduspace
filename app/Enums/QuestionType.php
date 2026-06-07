<?php

namespace App\Enums;

enum QuestionType: string
{
    case ShortAnswer = 'short_answer';
    case MultipleChoice = 'multiple_choice';

    public function label(): string
    {
        return match ($this) {
            self::ShortAnswer => 'Short Answer',
            self::MultipleChoice => 'Multiple Choice',
        };
    }
}
