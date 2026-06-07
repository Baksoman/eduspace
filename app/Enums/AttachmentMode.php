<?php

namespace App\Enums;

enum AttachmentMode: string
{
    case View = 'view';
    case Edit = 'edit';
    case Copy = 'copy';

    public function label(): string
    {
        return match ($this) {
            self::View => 'Students can view file',
            self::Edit => 'Students can edit file',
            self::Copy => 'Make a copy for each student',
        };
    }
}
